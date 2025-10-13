<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LowonganKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LowonganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = LowonganKerja::with('creator');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('perusahaan', 'like', '%' . $request->search . '%');
            });
        }
        
        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $lowongan = $query->latest()->paginate(10);
        
        return view('admin.lowongan.index', compact('lowongan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.lowongan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tipe_pekerjaan' => 'required|in:full-time,part-time,contract,internship',
            'gaji_min' => 'nullable|numeric|min:0',
            'gaji_max' => 'nullable|numeric|min:0|gte:gaji_min',
            'deskripsi' => 'required|string',
            'requirements' => 'required|string',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string|max:20',
            'deadline' => 'required|date|after:today',
            'status' => 'required|in:active,closed',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('lowongan', 'public');
        }

        LowonganKerja::create([
            'judul' => $request->judul,
            'perusahaan' => $request->perusahaan,
            'lokasi' => $request->lokasi,
            'tipe_pekerjaan' => $request->tipe_pekerjaan,
            'gaji_min' => $request->gaji_min,
            'gaji_max' => $request->gaji_max,
            'deskripsi' => $request->deskripsi,
            'requirements' => $request->requirements,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'gambar' => $gambarPath,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.lowongan.index')
                        ->with('success', 'Lowongan kerja berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lowongan = LowonganKerja::with('creator')->findOrFail($id);
        
        return view('admin.lowongan.show', compact('lowongan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lowongan = LowonganKerja::with('creator')->findOrFail($id);
        
        return view('admin.lowongan.edit', compact('lowongan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $lowongan = LowonganKerja::findOrFail($id);
        
        $request->validate([
            'judul' => 'required|string|max:255',
            'perusahaan' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tipe_pekerjaan' => 'required|in:full-time,part-time,contract,internship',
            'gaji_min' => 'nullable|numeric|min:0',
            'gaji_max' => 'nullable|numeric|min:0|gte:gaji_min',
            'deskripsi' => 'required|string',
            'requirements' => 'required|string',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string|max:20',
            'deadline' => 'required|date',
            'status' => 'required|in:active,closed',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $updateData = [
            'judul' => $request->judul,
            'perusahaan' => $request->perusahaan,
            'lokasi' => $request->lokasi,
            'tipe_pekerjaan' => $request->tipe_pekerjaan,
            'gaji_min' => $request->gaji_min,
            'gaji_max' => $request->gaji_max,
            'deskripsi' => $request->deskripsi,
            'requirements' => $request->requirements,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'deadline' => $request->deadline,
            'status' => $request->status,
        ];

        // Handle file upload
        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($lowongan->gambar && Storage::disk('public')->exists($lowongan->gambar)) {
                Storage::disk('public')->delete($lowongan->gambar);
            }
            
            // Store new image
            $updateData['gambar'] = $request->file('gambar')->store('lowongan', 'public');
        }

        $lowongan->update($updateData);

        return redirect()->route('admin.lowongan.index')
                        ->with('success', 'Lowongan kerja berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lowongan = LowonganKerja::findOrFail($id);
        
        // Delete image file if exists
        if ($lowongan->gambar && Storage::disk('public')->exists($lowongan->gambar)) {
            Storage::disk('public')->delete($lowongan->gambar);
        }
        
        $lowongan->delete();
        
        return redirect()->route('admin.lowongan.index')
                        ->with('success', 'Lowongan kerja berhasil dihapus.');
    }
    
    /**
     * Update status of job posting
     */
    public function updateStatus(Request $request, string $id)
    {
        $lowongan = LowonganKerja::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:active,closed'
        ]);
        
        $lowongan->update([
            'status' => $request->status
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Status lowongan berhasil diperbarui.'
        ]);
    }
}
