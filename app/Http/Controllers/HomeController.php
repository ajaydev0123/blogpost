<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPosts = Post::published()->featured()->with('category', 'user')->latest()->take(3)->get();
        $recentPosts = Post::published()->with('category', 'user')->latest()->take(6)->get();

        $featuredBlogs = Blog::where('status', 'published')
            ->where('is_featured', true)
            ->with('category', 'user')
            ->latest()
            ->take(3)
            ->get();

        $recentBlogs = Blog::where('status', 'published')
            ->with('category', 'user')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::where('is_active', true)->withCount('posts')->get();
        $popularTags = Tag::withCount('posts')->orderBy('posts_count', 'desc')->take(10)->get();

        return view('frontend.home', compact(
            'featuredPosts',
            'recentPosts',
            'featuredBlogs',
            'recentBlogs',
            'categories',
            'popularTags'
        ));
    }
}
