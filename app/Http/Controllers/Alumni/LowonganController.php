<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\LowonganKerja;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    /**
     * Display a listing of lowongan for alumni
     */
    public function index(Request $request)
    {
        $query = LowonganKerja::where('status', 'active')
                              ->orderBy('created_at', 'desc');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('perusahaan', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }
        
        // Location filter
        if ($request->has('lokasi') && $request->lokasi) {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }
        
        // Job type filter
        if ($request->has('tipe_pekerjaan') && $request->tipe_pekerjaan) {
            $query->where('tipe_pekerjaan', $request->tipe_pekerjaan);
        }
        
        // Salary range filter
        if ($request->has('gaji_min') && $request->gaji_min) {
            $query->where('gaji_min', '>=', $request->gaji_min);
        }
        
        $lowongan = $query->paginate(12);
        
        // Get filter options
        $locations = LowonganKerja::where('status', 'active')
                                 ->distinct()
                                 ->pluck('lokasi')
                                 ->filter()
                                 ->sort();
        
        $jobTypes = ['full-time', 'part-time', 'contract', 'internship', 'freelance'];
        
        return view('alumni.lowongan.index', compact('lowongan', 'locations', 'jobTypes'));
    }
    
    /**
     * Display the specified lowongan
     */
    public function show($id)
    {
        $lowongan = LowonganKerja::where('status', 'active')->findOrFail($id);
        
        // Get related lowongan
        $relatedLowongan = LowonganKerja::where('status', 'active')
                                       ->where('id', '!=', $id)
                                       ->where('lokasi', 'like', '%' . explode(',', $lowongan->lokasi)[0] . '%')
                                       ->limit(3)
                                       ->get();
        
        return view('alumni.lowongan.show', compact('lowongan', 'relatedLowongan'));
    }
}
