<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PembayaranSiswa;
use App\Models\JenisPembayaran;
use App\Models\User;
use App\Models\Kwitansi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PembayaranSiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PembayaranSiswa::with(['siswa', 'jenisPembayaran', 'petugas']);

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan jenis pembayaran
        if ($request->filled('jenis_pembayaran_id')) {
            $query->where('payment_type_id', $request->jenis_pembayaran_id);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal_bayar', [$request->tanggal_dari, $request->tanggal_sampai]);
        }

        // Search siswa
        if ($request->filled('search')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $pembayaran = $query->orderBy('tanggal_bayar', 'desc')->paginate(15);
        $jenisPembayaran = JenisPembayaran::active()->get();

        return view('admin.pembayaran.siswa.index', compact('pembayaran', 'jenisPembayaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = User::where('role', 'alumni')->orderBy('name')->get();
        $jenisPembayaran = JenisPembayaran::active()->orderBy('kategori')->orderBy('nama_jenis')->get();

        return view('admin.pembayaran.siswa.create', compact('siswa', 'jenisPembayaran'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'jenis_pembayaran_id' => 'required|exists:payment_types,id',
            'tanggal_bayar' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'status' => 'required|in:Lunas,Belum Lunas,Cicilan',
            'metode_bayar' => 'required|string|max:255',
            'no_referensi' => 'nullable|string|max:255',
            'catatan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['payment_type_id'] = $data['jenis_pembayaran_id'];
            unset($data['jenis_pembayaran_id']);
            
            $pembayaran = PembayaranSiswa::create([
                ...$data,
                'petugas_id' => Auth::id()
            ]);

            // Auto generate kwitansi jika status lunas
            if ($pembayaran->status === 'Lunas') {
                $this->generateKwitansi($pembayaran);
            }

            DB::commit();

            return redirect()->route('admin.pembayaran-siswa.index')
                ->with('success', 'Pembayaran berhasil dicatat.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(PembayaranSiswa $pembayaranSiswa)
    {
        $pembayaranSiswa->load(['siswa', 'jenisPembayaran', 'petugas', 'kwitansi']);
        
        return view('admin.pembayaran.siswa.show', compact('pembayaranSiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PembayaranSiswa $pembayaranSiswa)
    {
        $siswa = User::where('role', 'alumni')->orderBy('name')->get();
        $jenisPembayaran = JenisPembayaran::active()->orderBy('kategori')->orderBy('nama_jenis')->get();

        return view('admin.pembayaran.siswa.edit', compact('pembayaranSiswa', 'siswa', 'jenisPembayaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PembayaranSiswa $pembayaranSiswa)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'jenis_pembayaran_id' => 'required|exists:payment_types,id',
            'tanggal_bayar' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'status' => 'required|in:Lunas,Belum Lunas,Cicilan',
            'metode_bayar' => 'required|string|max:255',
            'no_referensi' => 'nullable|string|max:255',
            'catatan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $oldStatus = $pembayaranSiswa->status;
            
            $data = $request->all();
            $data['payment_type_id'] = $data['jenis_pembayaran_id'];
            unset($data['jenis_pembayaran_id']);
            
            $pembayaranSiswa->update($data);

            // Generate kwitansi jika status berubah menjadi lunas
            if ($oldStatus !== 'Lunas' && $request->status === 'Lunas' && !$pembayaranSiswa->kwitansi) {
                $this->generateKwitansi($pembayaranSiswa);
            }

            DB::commit();

            return redirect()->route('admin.pembayaran-siswa.index')
                ->with('success', 'Pembayaran berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PembayaranSiswa $pembayaranSiswa)
    {
        DB::beginTransaction();
        try {
            // Delete kwitansi file if exists
            if ($pembayaranSiswa->kwitansi && $pembayaranSiswa->kwitansi->file_path) {
                $filePath = storage_path('app/public/' . $pembayaranSiswa->kwitansi->file_path);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            $pembayaranSiswa->delete();
            DB::commit();

            return redirect()->route('admin.pembayaran-siswa.index')
                ->with('success', 'Pembayaran berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Generate kwitansi PDF
     */
    public function cetakKwitansi(PembayaranSiswa $pembayaranSiswa)
    {
        if (!$pembayaranSiswa->kwitansi) {
            $this->generateKwitansi($pembayaranSiswa);
        }

        $kwitansi = $pembayaranSiswa->kwitansi;
        $pembayaranSiswa->load(['siswa', 'jenisPembayaran', 'petugas']);
        
        // Rename variable for consistency with template
        $pembayaran = $pembayaranSiswa;

        $pdf = PDF::loadView('admin.pembayaran.kwitansi.template', compact('pembayaran', 'kwitansi'));
        
        return $pdf->download("Kwitansi-{$kwitansi->no_kwitansi}.pdf");
    }

    /**
     * Generate kwitansi internal method
     */
    private function generateKwitansi(PembayaranSiswa $pembayaran)
    {
        $noKwitansi = PembayaranSiswa::generateNoKwitansi();
        
        $kwitansi = Kwitansi::create([
            'payment_id' => $pembayaran->id,
            'no_kwitansi' => $noKwitansi,
            'tanggal_cetak' => now()
        ]);

        // Generate PDF and save to storage
        $pembayaran->load(['siswa', 'jenisPembayaran', 'petugas']);
        $pdf = PDF::loadView('admin.pembayaran.kwitansi.template', compact('pembayaran', 'kwitansi'));
        
        $fileName = "kwitansi/{$noKwitansi}.pdf";
        $filePath = storage_path('app/public/' . $fileName);
        
        // Create directory if not exists
        $directory = dirname($filePath);
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        $pdf->save($filePath);
        
        $kwitansi->update(['file_path' => $fileName]);
        
        return $kwitansi;
    }

    /**
     * Dashboard statistics
     */
    public function dashboard()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        
        $stats = [
            'total_pembayaran_hari_ini' => PembayaranSiswa::whereDate('tanggal_bayar', $today)->sum('jumlah'),
            'total_pembayaran_bulan_ini' => PembayaranSiswa::where('tanggal_bayar', '>=', $thisMonth)->sum('jumlah'),
            'jumlah_transaksi_hari_ini' => PembayaranSiswa::whereDate('tanggal_bayar', $today)->count(),
            'siswa_belum_lunas' => PembayaranSiswa::belumLunas()->count(),
        ];

        // Chart data untuk 7 hari terakhir
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData['labels'][] = $date->format('d/m');
            $chartData['data'][] = PembayaranSiswa::whereDate('tanggal_bayar', $date)->sum('jumlah');
        }

        return view('admin.pembayaran.dashboard', compact('stats', 'chartData'));
    }
}
