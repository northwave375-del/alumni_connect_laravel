<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\ForumTopic;
use App\Models\ForumPost;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    /**
     * Display a listing of forum topics for alumni
     */
    public function index(Request $request)
    {
        $query = ForumTopic::where('status', 'active')
                           ->with(['user', 'posts'])
                           ->withCount('posts')
                           ->orderBy('created_at', 'desc');
        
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
        
        $topics = $query->paginate(10);
        
        // Get categories for filter
        $categories = ForumTopic::where('status', 'active')
                               ->distinct()
                               ->pluck('kategori')
                               ->filter()
                               ->sort();
        
        // Get recent posts
        $recentPosts = ForumPost::with(['user', 'topic'])
                               ->whereHas('topic', function($q) {
                                   $q->where('status', 'active');
                               })
                               ->orderBy('created_at', 'desc')
                               ->limit(5)
                               ->get();
        
        return view('alumni.forum.index', compact('topics', 'categories', 'recentPosts'));
    }
    
    /**
     * Display the specified forum topic
     */
    public function show($id)
    {
        $topic = ForumTopic::where('status', 'active')
                          ->with(['creator', 'posts.user', 'posts.replies.user'])
                          ->findOrFail($id);
        
        // Get posts with pagination (only parent posts, not replies)
        $posts = ForumPost::where('topic_id', $id)
                         ->whereNull('parent_id')
                         ->with(['user', 'replies.user'])
                         ->orderBy('created_at', 'asc')
                         ->paginate(10);
        
        // Get related topics
        $relatedTopics = ForumTopic::where('status', 'active')
                                  ->where('id', '!=', $id)
                                  ->where('kategori', $topic->kategori)
                                  ->limit(5)
                                  ->get();
        
        return view('alumni.forum.show', compact('topic', 'posts', 'relatedTopics'));
    }
    
    /**
     * Store a new forum post
     */
    public function storePost(Request $request, string $topicId)
    {
        $topic = ForumTopic::where('status', 'active')->findOrFail($topicId);
        
        $request->validate([
            'konten' => 'required|string|max:2000',
        ]);

        ForumPost::create([
            'topic_id' => $topic->id,
            'user_id' => auth()->id(),
            'konten' => $request->konten,
            'parent_id' => null,
        ]);

        return redirect()->back()
                        ->with('success', 'Postingan berhasil ditambahkan.');
    }
    
    /**
     * Store a reply to a forum post
     */
    public function storeReply(Request $request, string $postId)
    {
        $post = ForumPost::findOrFail($postId);
        
        // Check if topic is still active
        if ($post->topic->status !== 'active') {
            return redirect()->back()
                            ->with('error', 'Topik ini sudah ditutup untuk diskusi.');
        }
        
        $request->validate([
            'konten' => 'required|string|max:2000',
        ]);

        ForumPost::create([
            'topic_id' => $post->topic_id,
            'user_id' => auth()->id(),
            'konten' => $request->konten,
            'parent_id' => $post->id,
        ]);

        return redirect()->back()
                        ->with('success', 'Balasan berhasil ditambahkan.');
    }
}
