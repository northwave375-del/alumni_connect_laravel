<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusans = Jurusan::orderBy('nama_jurusan')->get();
        return view('admin.jurusan.index', compact('jurusans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusans',
            'kode_jurusan' => 'required|string|max:10|unique:jurusans',
            'deskripsi' => 'nullable|string|max:1000',
            'is_active' => 'boolean'
        ]);

        Jurusan::create([
            'nama_jurusan' => $request->nama_jurusan,
            'kode_jurusan' => strtoupper($request->kode_jurusan),
            'deskripsi' => $request->deskripsi,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Jurusan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('admin.jurusan.show', compact('jurusan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusans,nama_jurusan,' . $id,
            'kode_jurusan' => 'required|string|max:10|unique:jurusans,kode_jurusan,' . $id,
            'deskripsi' => 'nullable|string|max:1000',
            'is_active' => 'boolean'
        ]);

        $jurusan->update([
            'nama_jurusan' => $request->nama_jurusan,
            'kode_jurusan' => strtoupper($request->kode_jurusan),
            'deskripsi' => $request->deskripsi,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Jurusan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        
        // Check if jurusan is being used by alumni
        if ($jurusan->alumniProfiles()->count() > 0) {
            return redirect()->route('admin.jurusan.index')
                ->with('error', 'Jurusan tidak dapat dihapus karena masih digunakan oleh alumni!');
        }
        
        $jurusan->delete();
        
        return redirect()->route('admin.jurusan.index')
            ->with('success', 'Jurusan berhasil dihapus!');
    }

    /**
     * Toggle active status
     */
    public function toggleStatus(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update(['is_active' => !$jurusan->is_active]);
        
        $status = $jurusan->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.jurusan.index')
            ->with('success', "Jurusan berhasil {$status}!");
    }
}
