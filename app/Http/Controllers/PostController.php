<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function show(Post $post)
    {
        // Only show published posts to non-admin users
        if ($post->status !== 'published' && (!auth()->check() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        $post->load('category', 'user', 'tags', 'approvedComments.replies');
        $post->incrementViews();

        $relatedPosts = Post::published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return view('frontend.post', compact('post', 'relatedPosts'));
    }
}
