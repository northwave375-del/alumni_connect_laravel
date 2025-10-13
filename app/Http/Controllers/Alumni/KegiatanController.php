<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Display a listing of kegiatan for alumni
     */
    public function index(Request $request)
    {
        $query = Kegiatan::where('status', 'active')
                         ->orderBy('tanggal_kegiatan', 'desc');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%');
            });
        }
        
        // Category filter
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }
        
        $kegiatan = $query->paginate(12);
        
        // Get categories for filter
        $categories = Kegiatan::where('status', 'active')
                             ->distinct()
                             ->pluck('kategori')
                             ->filter()
                             ->sort();
        
        return view('alumni.kegiatan.index', compact('kegiatan', 'categories'));
    }
    
    /**
     * Display the specified kegiatan
     */
    public function show($id)
    {
        $kegiatan = Kegiatan::where('status', 'active')->findOrFail($id);
        
        // Get related kegiatan
        $relatedKegiatan = Kegiatan::where('status', 'active')
                                  ->where('id', '!=', $id)
                                  ->where('kategori', $kegiatan->kategori)
                                  ->limit(3)
                                  ->get();
        
        return view('alumni.kegiatan.show', compact('kegiatan', 'relatedKegiatan'));
    }
}
