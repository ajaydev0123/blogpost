<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class AdminCommentController extends Controller
{
    /**
     * Display a listing of the comments.
     */
    public function index(Request $request)
    {
        $query = Comment::with('post')->latest();

        // Add filtering based on status
        if ($request->has('status') && $request->status !== 'all') {
            $status = $request->status === 'approved' ? true : false;
            $query->where('is_approved', $status);
        }

        $comments = $query->paginate(20);

        return view('admin.comments.index', compact('comments'));
    }

    /**
     * Approve a pending comment.
     */
    public function approve(Comment $comment)
    {
        $comment->update(['is_approved' => true]);

        return back()->with('success', 'Comment has been approved successfully!');
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }
}
