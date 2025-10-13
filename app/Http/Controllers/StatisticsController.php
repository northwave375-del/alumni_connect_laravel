<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use App\Models\LowonganKerja;
use App\Models\Kegiatan;
use App\Models\ForumTopic;
use App\Models\Galeri;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    /**
     * Get real-time statistics for homepage
     */
    public function getStats()
    {
        try {
            $stats = [
                'total_alumni' => AlumniProfile::count(),
                'lowongan_aktif' => LowonganKerja::where('status', 'aktif')->count(),
                'galeri' => Galeri::count(),
                'forum_aktif' => ForumTopic::where('status', 'aktif')->count(),
                'timestamp' => now()->toISOString()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
