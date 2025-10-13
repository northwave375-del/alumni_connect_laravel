<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisPembayaran;
use Illuminate\Http\Request;

class JenisPembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenisPembayaran = JenisPembayaran::orderBy('kategori')
            ->orderBy('nama_jenis')
            ->paginate(10);

        return view('admin.pembayaran.jenis.index', compact('jenisPembayaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pembayaran.jenis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'kategori' => 'required|in:SPP,Daftar Ulang,Ujian,Kegiatan,Lainnya',
            'keterangan' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        JenisPembayaran::create($request->all());

        return redirect()->route('admin.jenis-pembayaran.index')
            ->with('success', 'Jenis pembayaran berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(JenisPembayaran $jenisPembayaran)
    {
        $jenisPembayaran->load(['pembayaranSiswa.siswa', 'pembayaranSiswa.petugas']);
        
        return view('admin.pembayaran.jenis.show', compact('jenisPembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JenisPembayaran $jenisPembayaran)
    {
        return view('admin.pembayaran.jenis.edit', compact('jenisPembayaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JenisPembayaran $jenisPembayaran)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'kategori' => 'required|in:SPP,Daftar Ulang,Ujian,Kegiatan,Lainnya',
            'keterangan' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $jenisPembayaran->update($request->all());

        return redirect()->route('admin.jenis-pembayaran.index')
            ->with('success', 'Jenis pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JenisPembayaran $jenisPembayaran)
    {
        // Check if there are related payments
        if ($jenisPembayaran->pembayaranSiswa()->count() > 0) {
            return redirect()->route('admin.jenis-pembayaran.index')
                ->with('error', 'Tidak dapat menghapus jenis pembayaran yang sudah memiliki transaksi.');
        }

        $jenisPembayaran->delete();

        return redirect()->route('admin.jenis-pembayaran.index')
            ->with('success', 'Jenis pembayaran berhasil dihapus.');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(JenisPembayaran $jenisPembayaran)
    {
        $jenisPembayaran->update([
            'is_active' => !$jenisPembayaran->is_active
        ]);

        $status = $jenisPembayaran->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.jenis-pembayaran.index')
            ->with('success', "Jenis pembayaran berhasil {$status}.");
    }
}
