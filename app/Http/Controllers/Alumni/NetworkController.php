<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AlumniProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NetworkController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'alumni')
            ->where('id', '!=', Auth::id())
            ->with(['alumniProfile']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('alumniProfile', function($subQuery) use ($search) {
                      $subQuery->where('jurusan', 'like', "%{$search}%")
                               ->orWhere('perusahaan', 'like', "%{$search}%")
                               ->orWhere('pekerjaan_saat_ini', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by graduation year
        if ($request->filled('tahun_lulus')) {
            $query->whereHas('alumniProfile', function($q) use ($request) {
                $q->where('tahun_lulus', $request->tahun_lulus);
            });
        }

        // Filter by major
        if ($request->filled('jurusan')) {
            $query->whereHas('alumniProfile', function($q) use ($request) {
                $q->where('jurusan', 'like', "%{$request->jurusan}%");
            });
        }

        // Filter by status
        if ($request->filled('status_alumni')) {
            $query->whereHas('alumniProfile', function($q) use ($request) {
                $q->where('status_alumni', $request->status_alumni);
            });
        }

        // Filter by verification status
        if ($request->filled('verification')) {
            $query->whereHas('alumniProfile', function($q) use ($request) {
                $q->where('status_verifikasi', $request->verification);
            });
        }

        $alumni = $query->paginate(12);

        // Get filter options
        $graduationYears = AlumniProfile::select('tahun_lulus')
            ->whereNotNull('tahun_lulus')
            ->distinct()
            ->orderBy('tahun_lulus', 'desc')
            ->pluck('tahun_lulus');

        $majors = AlumniProfile::select('jurusan')
            ->whereNotNull('jurusan')
            ->distinct()
            ->orderBy('jurusan')
            ->pluck('jurusan');

        return view('alumni.network', compact('alumni', 'graduationYears', 'majors'));
    }

    public function show($id)
    {
        $alumni = User::where('role', 'alumni')
            ->where('id', $id)
            ->with(['alumniProfile'])
            ->firstOrFail();

        return view('alumni.network-profile', compact('alumni'));
    }

    public function statistics()
    {
        $stats = [
            'total_alumni' => User::where('role', 'alumni')->count(),
            'verified_alumni' => User::where('role', 'alumni')
                ->whereHas('alumniProfile', function($q) {
                    $q->where('status_verifikasi', 'verified');
                })->count(),
            'by_status' => AlumniProfile::selectRaw('status_alumni, COUNT(*) as count')
                ->whereNotNull('status_alumni')
                ->groupBy('status_alumni')
                ->pluck('count', 'status_alumni')
                ->toArray(),
            'by_year' => AlumniProfile::selectRaw('tahun_lulus, COUNT(*) as count')
                ->whereNotNull('tahun_lulus')
                ->groupBy('tahun_lulus')
                ->orderBy('tahun_lulus', 'desc')
                ->limit(10)
                ->pluck('count', 'tahun_lulus')
                ->toArray(),
            'by_major' => AlumniProfile::selectRaw('jurusan, COUNT(*) as count')
                ->whereNotNull('jurusan')
                ->groupBy('jurusan')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->pluck('count', 'jurusan')
                ->toArray(),
        ];

        return view('alumni.statistics', compact('stats'));
    }
}
