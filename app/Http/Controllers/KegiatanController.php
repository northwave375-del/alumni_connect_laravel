<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::where('status', 'published')->with('penulis');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }
        
        // Category filter (if we add categories later)
        if ($request->has('kategori') && $request->kategori) {
            // Add category filter when implemented
        }
        
        $berita = $query->latest()->paginate(6);
        
        return view('kegiatan.index', compact('berita'));
    }
    
    public function show($id)
    {
        $berita = Berita::where('status', 'published')
                       ->with('penulis')
                       ->findOrFail($id);
                       
        return view('kegiatan.show', compact('berita'));
    }
}
