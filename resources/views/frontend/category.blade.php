@extends('layouts.app')

@section('title', $category->name . ' - Blog System')
@section('meta_description', $category->description)

@section('content')
<div class="container my-5">
    <!-- Category Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-primary text-white p-4 rounded">
                <h1 class="mb-2">{{ $category->name }}</h1>
                <p class="mb-0">{{ $category->description }}</p>
                <small>{{ $posts->total() }} posts in this category</small>
            </div>
        </div>
    </div>

    <!-- Posts Grid -->
    <div class="row">
        @forelse($posts as $post)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100">
                @if($post->featured_image)
                <img src="{{ Storage::url($post->featured_image) }}"
                     class="card-img-top" alt="{{ $post->title }}"
                     style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    @if($post->is_featured)
                    <span class="badge bg-warning text-dark mb-2">Featured</span>
                    @endif
                    <h5 class="card-title">
                        <a href="{{ route('post.show', $post->slug) }}"
                           class="text-decoration-none">
                            {{ $post->title }}
                        </a>
                    </h5>
                    <p class="card-text">{{ Str::limit($post->excerpt, 100) }}</p>
                </div>
                <div class="card-footer bg-transparent">
                    <small class="text-muted">
                        By {{ $post->user->name }} •
                        {{ $post->published_at->format('M d, Y') }} •
                        {{ $post->views_count }} views
                    </small>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <h5>No posts found</h5>
                <p>There are no published posts in this category yet.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Back to Home</a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($posts->hasPages())
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-center">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
