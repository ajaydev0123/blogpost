<?php

namespace App\Http\Controllers;

use App\Models\Tag;

class TagController extends Controller
{
    public function show(Tag $tag)
    {
        $posts = $tag->posts()
            ->published()
            ->with('user', 'category')
            ->latest('published_at')
            ->paginate(12);

        return view('frontend.tag', compact('tag', 'posts'));
    }
}
