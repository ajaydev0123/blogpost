<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::published()
                    ->with(['user', 'category', 'tags'])
                    ->latest('published_at')
                    ->paginate(12);

        $featuredBlogs = Blog::published()
                            ->featured()
                            ->latest('published_at')
                            ->limit(3)
                            ->get();

        return view('frontend.index', compact('blogs', 'featuredBlogs'));
    }

    public function show(Blog $blog)
    {
        // Increment views
        $blog->increment('views_count');

        // Get related blogs
        $relatedBlogs = Blog::published()
                           ->where('id', '!=', $blog->id)
                           ->where('category_id', $blog->category_id)
                           ->latest('published_at')
                           ->limit(4)
                           ->get();

        return view('frontend.blog', compact('blog', 'relatedBlogs'));
    }

    public function category(Category $category)
    {
        $blogs = Blog::published()
                    ->byCategory($category->id)
                    ->with(['user', 'category', 'tags'])
                    ->latest('published_at')
                    ->paginate(12);

        return view('frontend.category', compact('blogs', 'category'));
    }

    public function tag(Tag $tag)
    {
        $blogs = $tag->blogs()
                    ->published()
                    ->with(['user', 'category', 'tags'])
                    ->latest('published_at')
                    ->paginate(12);

        return view('frontend.tag', compact('blogs', 'tag'));
    }
}
