<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AlumniProfile;
use App\Models\Berita;
use App\Models\LowonganKerja;
use App\Models\ForumTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        // Use optimized cache keys and shorter durations for better performance
        $stats = Cache::remember('admin.dashboard.stats', 180, function () {
            return [
                'total_alumni' => User::where('role', 'alumni')->count(),
                'lowongan_aktif' => LowonganKerja::where('status', 'active')->count(),
                'galeri' => \App\Models\Galeri::count(),
                'diskusi_aktif' => ForumTopic::where('status', 'active')->count(),
            ];
        });

        // Alumni statistics for charts - use single query with groupBy
        $alumni_stats = Cache::remember('admin.dashboard.alumni_stats', 180, function () {
            $statusCounts = AlumniProfile::selectRaw('status_alumni, COUNT(*) as count')
                ->groupBy('status_alumni')
                ->pluck('count', 'status_alumni')
                ->toArray();
            
            return [
                'bekerja' => $statusCounts['bekerja'] ?? 0,
                'kuliah' => $statusCounts['kuliah'] ?? 0,
                'wirausaha' => $statusCounts['wirausaha'] ?? 0,
                'mencari_kerja' => $statusCounts['mencari_kerja'] ?? 0,
            ];
        });

        // Verification statistics - use single query with groupBy
        $verification_stats = Cache::remember('admin.dashboard.verification_stats', 180, function () {
            $verificationCounts = User::where('role', 'alumni')
                ->selectRaw('verification_status, COUNT(*) as count')
                ->groupBy('verification_status')
                ->pluck('count', 'verification_status')
                ->toArray();
            
            return [
                'verified' => $verificationCounts['verified'] ?? 0,
                'pending' => $verificationCounts['pending'] ?? 0,
                'rejected' => $verificationCounts['rejected'] ?? 0,
            ];
        });

        // Recent alumni with optimized query
        $recent_alumni = Cache::remember('admin.dashboard.recent_alumni', 120, function () {
            return User::where('role', 'alumni')
                ->with(['alumniProfile:id,user_id,nama_lengkap,jurusan,status_verifikasi'])
                ->select('id', 'name', 'created_at')
                ->latest()
                ->take(3)
                ->get();
        });

        return view('admin.dashboard', compact('stats', 'alumni_stats', 'verification_stats', 'recent_alumni'));
    }
}
