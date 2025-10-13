<?php

namespace App\Http\Controllers;

use App\Models\LowonganKerja;
use Illuminate\Http\Request;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $query = LowonganKerja::where('status', 'active')->with('creator');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('perusahaan', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }
        
        // Location filter
        if ($request->has('lokasi') && $request->lokasi) {
            $query->where('lokasi', 'like', '%' . $request->lokasi . '%');
        }
        
        $lowongan = $query->latest()->paginate(6);
        
        return view('lowongan.index', compact('lowongan'));
    }
    
    public function show($id)
    {
        $lowongan = LowonganKerja::where('status', 'active')
                                ->with('creator')
                                ->findOrFail($id);
                                
        return view('lowongan.show', compact('lowongan'));
    }
}
