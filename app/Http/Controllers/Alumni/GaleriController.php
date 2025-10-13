<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    /**
     * Display a listing of the gallery
     */
    public function index(Request $request)
    {
        $query = Galeri::orderBy('created_at', 'desc');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }
        
        // Category filter
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }
        
        $galeri = $query->paginate(12);
        
        // Get categories for filter
        $categories = Galeri::distinct()
                           ->pluck('kategori')
                           ->filter()
                           ->sort();
        
        return view('alumni.galeri.index', compact('galeri', 'categories'));
    }

    /**
     * Display the specified gallery item
     */
    public function show($id)
    {
        $galeri = Galeri::with('uploader')->findOrFail($id);
        
        // Get related gallery items
        $relatedGaleri = Galeri::where('id', '!=', $id)
                              ->where('kategori', $galeri->kategori)
                              ->limit(6)
                              ->get();
        
        // If no related items in same category, get random items
        if ($relatedGaleri->count() < 6) {
            $additionalItems = Galeri::where('id', '!=', $id)
                                    ->whereNotIn('id', $relatedGaleri->pluck('id'))
                                    ->inRandomOrder()
                                    ->limit(6 - $relatedGaleri->count())
                                    ->get();
            
            $relatedGaleri = $relatedGaleri->merge($additionalItems);
        }
        
        return view('alumni.galeri.show', compact('galeri', 'relatedGaleri'));
    }
}
