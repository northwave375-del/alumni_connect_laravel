<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumTopic;
use App\Models\ForumPost;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ForumTopic::with(['creator', 'posts']);
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }
        
        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $topics = $query->latest()->paginate(10);
        
        return view('admin.forum.index', compact('topics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.forum.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'status' => 'required|in:active,closed',
        ]);

        ForumTopic::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'status' => $request->status,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.forum.index')
                        ->with('success', 'Topik forum berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $topic = ForumTopic::with(['creator', 'posts.user', 'posts.replies.user'])
                          ->findOrFail($id);
        
        return view('admin.forum.show', compact('topic'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $topic = ForumTopic::with('creator')->findOrFail($id);
        
        return view('admin.forum.edit', compact('topic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $topic = ForumTopic::findOrFail($id);
        
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'status' => 'required|in:active,closed',
        ]);

        $topic->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.forum.index')
                        ->with('success', 'Topik forum berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $topic = ForumTopic::findOrFail($id);
        
        // Delete all posts related to this topic
        $topic->posts()->delete();
        
        // Delete the topic
        $topic->delete();
        
        return redirect()->route('admin.forum.index')
                        ->with('success', 'Topik forum dan semua postingan terkait berhasil dihapus.');
    }
    
    /**
     * Update status of forum topic
     */
    public function updateStatus(Request $request, string $id)
    {
        $topic = ForumTopic::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:active,closed'
        ]);
        
        $topic->update([
            'status' => $request->status
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Status topik forum berhasil diperbarui.'
        ]);
    }
    
    /**
     * Store a new forum post
     */
    public function storePost(Request $request, string $topicId)
    {
        $topic = ForumTopic::findOrFail($topicId);
        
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
    
    /**
     * Delete a forum post
     */
    public function deletePost(string $postId)
    {
        $post = ForumPost::findOrFail($postId);
        
        // Delete all replies to this post
        $post->replies()->delete();
        
        // Delete the post
        $post->delete();
        
        return redirect()->back()
                        ->with('success', 'Postingan forum berhasil dihapus.');
    }
}
