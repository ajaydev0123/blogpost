<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'author_name' => 'required|max:255',
            'author_email' => 'required|email|max:255',
            'content' => 'required|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        Comment::create($validated);

        return back()->with('success', 'Comment submitted successfully! It will be visible after approval.');
    }
}
