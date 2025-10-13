<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $feedback = Feedback::orderBy('created_at', 'desc')->get();
        
        return view('admin.feedback.index', compact('feedback'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $feedback = Feedback::findOrFail($id);
        
        // Mark as read if it's unread
        if ($feedback->status === 'unread') {
            $feedback->markAsRead();
        }
        
        return view('admin.feedback.show', compact('feedback'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $feedback = Feedback::findOrFail($id);
        
        $request->validate([
            'admin_reply' => 'required|string|max:2000'
        ]);
        
        $feedback->markAsReplied(auth()->id(), $request->admin_reply);
        
        // Here you could send an email to the user
        // Mail::to($feedback->email)->send(new FeedbackReply($feedback));
        
        return redirect()->route('admin.feedback.index')
            ->with('success', 'Balasan berhasil dikirim!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();
        
        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback berhasil dihapus!');
    }
    
    /**
     * Mark feedback as read via AJAX
     */
    public function markAsRead(string $id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->markAsRead();
        
        return response()->json(['success' => true]);
    }
}
