<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PembayaranSiswa;
use App\Models\JenisPembayaran;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPembayaranController extends Controller
{
    /**
     * Display laporan pembayaran
     */
    public function index(Request $request)
    {
        $query = PembayaranSiswa::with(['siswa', 'jenisPembayaran', 'petugas']);

        // Filter berdasarkan tanggal
        $tanggalDari = $request->tanggal_dari ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? Carbon::now()->format('Y-m-d');
        
        $query->whereBetween('tanggal_bayar', [$tanggalDari, $tanggalSampai]);

        // Filter berdasarkan jenis pembayaran
        if ($request->filled('jenis_pembayaran_id')) {
            $query->where('jenis_pembayaran_id', $request->jenis_pembayaran_id);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan angkatan (tahun masuk)
        if ($request->filled('angkatan')) {
            $query->whereHas('siswa.alumniProfile', function ($q) use ($request) {
                $q->where('tahun_masuk', $request->angkatan);
            });
        }

        $pembayaran = $query->orderBy('tanggal_bayar', 'desc')->get();
        
        // Summary statistics
        $summary = [
            'total_transaksi' => $pembayaran->count(),
            'total_nominal' => $pembayaran->sum('jumlah'),
            'total_lunas' => $pembayaran->where('status', 'Lunas')->sum('jumlah'),
            'total_belum_lunas' => $pembayaran->where('status', 'Belum Lunas')->sum('jumlah'),
            'total_cicilan' => $pembayaran->where('status', 'Cicilan')->sum('jumlah'),
        ];

        // Group by jenis pembayaran
        $byJenisPembayaran = $pembayaran->groupBy('jenis_pembayaran.nama_jenis')
            ->map(function ($items) {
                return [
                    'jumlah_transaksi' => $items->count(),
                    'total_nominal' => $items->sum('jumlah'),
                    'lunas' => $items->where('status', 'Lunas')->count(),
                    'belum_lunas' => $items->where('status', 'Belum Lunas')->count(),
                ];
            });

        // Chart data
        $chartData = $this->generateChartData($pembayaran, $tanggalDari, $tanggalSampai);

        $jenisPembayaran = JenisPembayaran::active()->get();
        $angkatanList = User::whereHas('alumniProfile')
            ->with('alumniProfile')
            ->get()
            ->pluck('alumniProfile.tahun_masuk')
            ->unique()
            ->sort()
            ->values();

        return view('admin.pembayaran.laporan.index', compact(
            'pembayaran',
            'summary',
            'byJenisPembayaran',
            'chartData',
            'jenisPembayaran',
            'angkatanList',
            'tanggalDari',
            'tanggalSampai'
        ));
    }

    /**
     * Export laporan ke PDF
     */
    public function exportPdf(Request $request)
    {
        $query = PembayaranSiswa::with(['siswa', 'jenisPembayaran', 'petugas']);

        // Apply same filters as index
        $tanggalDari = $request->tanggal_dari ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? Carbon::now()->format('Y-m-d');
        
        $query->whereBetween('tanggal_bayar', [$tanggalDari, $tanggalSampai]);

        if ($request->filled('jenis_pembayaran_id')) {
            $query->where('jenis_pembayaran_id', $request->jenis_pembayaran_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('angkatan')) {
            $query->whereHas('siswa.alumniProfile', function ($q) use ($request) {
                $q->where('tahun_masuk', $request->angkatan);
            });
        }

        $pembayaran = $query->orderBy('tanggal_bayar', 'desc')->get();
        
        $summary = [
            'total_transaksi' => $pembayaran->count(),
            'total_nominal' => $pembayaran->sum('jumlah'),
            'total_lunas' => $pembayaran->where('status', 'Lunas')->sum('jumlah'),
            'total_belum_lunas' => $pembayaran->where('status', 'Belum Lunas')->sum('jumlah'),
            'total_cicilan' => $pembayaran->where('status', 'Cicilan')->sum('jumlah'),
        ];

        $pdf = PDF::loadView('admin.pembayaran.laporan.pdf', compact(
            'pembayaran',
            'summary',
            'tanggalDari',
            'tanggalSampai'
        ));

        $fileName = 'Laporan-Pembayaran-' . Carbon::parse($tanggalDari)->format('d-m-Y') . 
                   '-sd-' . Carbon::parse($tanggalSampai)->format('d-m-Y') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Export laporan ke Excel
     */
    public function exportExcel(Request $request)
    {
        // Implementation for Excel export using Laravel Excel package
        // This would require installing maatwebsite/excel package
        
        return response()->json([
            'message' => 'Fitur export Excel akan segera tersedia'
        ]);
    }

    /**
     * Generate chart data
     */
    private function generateChartData($pembayaran, $tanggalDari, $tanggalSampai)
    {
        $startDate = Carbon::parse($tanggalDari);
        $endDate = Carbon::parse($tanggalSampai);
        $diffInDays = $startDate->diffInDays($endDate);

        $chartData = [
            'daily' => [],
            'by_jenis' => [],
            'by_status' => []
        ];

        // Daily chart (max 30 days)
        if ($diffInDays <= 30) {
            $period = Carbon::parse($tanggalDari);
            while ($period->lte($endDate)) {
                $dayData = $pembayaran->filter(function ($item) use ($period) {
                    return Carbon::parse($item->tanggal_bayar)->isSameDay($period);
                });

                $chartData['daily']['labels'][] = $period->format('d/m');
                $chartData['daily']['data'][] = $dayData->sum('jumlah');
                
                $period->addDay();
            }
        }

        // By jenis pembayaran
        $byJenis = $pembayaran->groupBy('jenis_pembayaran.nama_jenis');
        foreach ($byJenis as $jenis => $items) {
            $chartData['by_jenis']['labels'][] = $jenis;
            $chartData['by_jenis']['data'][] = $items->sum('jumlah');
        }

        // By status
        $byStatus = $pembayaran->groupBy('status');
        foreach ($byStatus as $status => $items) {
            $chartData['by_status']['labels'][] = $status;
            $chartData['by_status']['data'][] = $items->sum('jumlah');
        }

        return $chartData;
    }
}
