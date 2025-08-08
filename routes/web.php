<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminTagController;
use App\Http\Controllers\Admin\AdminCommentController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\BlogController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/post/{post}', [PostController::class, 'show'])->name('post.show');
Route::get('/category/{category}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/tag/{tag}', [TagController::class, 'show'])->name('tag.show');
Route::post('/comment', [CommentController::class, 'store'])->name('comment.store');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blogs.show');

// Authentication Routes
Auth::routes();

// Admin Routes (Protected)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Posts Management
    Route::resource('posts', AdminPostController::class);
    Route::post('posts/{post}/toggle-featured', [AdminPostController::class, 'toggleFeatured'])->name('posts.toggle-featured');

    // CKEditor Image Upload - FIXED: Remove /admin/ prefix
    Route::post('ckeditor/upload', [AdminPostController::class, 'uploadImage'])->name('ckeditor.upload');

    // Categories Management
    Route::resource('categories', AdminCategoryController::class);

    // Tags Management
    Route::resource('tags', AdminTagController::class);

    // Comments Management
    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::post('comments/{comment}/approve', [AdminCommentController::class, 'approve'])->name('comments.approve');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');


    Route::resource('blogs', AdminBlogController::class);

});
