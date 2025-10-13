<?php

namespace App\Http\Controllers;

use App\Models\ForumTopic;
use App\Models\ForumPost;
use App\Models\User;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index(Request $request)
    {
        $query = ForumTopic::where('status', 'active')->with(['creator', 'posts']);
        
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
        
        $topics = $query->latest()->paginate(10);
        
        // Forum statistics
        $stats = [
            'total_topics' => ForumTopic::where('status', 'active')->count(),
            'total_posts' => ForumPost::count(),
            'total_members' => User::where('role', 'alumni')->count(),
        ];
        
        // Categories for filter
        $categories = ForumTopic::where('status', 'active')
                               ->distinct()
                               ->pluck('kategori')
                               ->filter()
                               ->sort();
        
        return view('forum.index', compact('topics', 'stats', 'categories'));
    }
    
    public function show($id)
    {
        $topic = ForumTopic::where('status', 'active')
                          ->with(['creator', 'posts.user'])
                          ->findOrFail($id);
                          
        return view('forum.show', compact('topic'));
    }
}
