<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $posts = $category->posts()
            ->published()
            ->with('user', 'category')
            ->latest('published_at')
            ->paginate(12);

        return view('frontend.category', compact('category', 'posts'));
    }
}
