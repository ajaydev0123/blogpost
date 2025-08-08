@extends('layouts.app')

@section('title', 'Home - Blog System')

@section('content')
<div class="homepage">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Discover Amazing
                    <span class="gradient-text">Stories & Ideas</span>
                </h1>
                <p class="hero-description">
                    Explore our collection of insightful articles, tutorials, and stories from passionate writers and industry experts.
                </p>
                <div class="search-box">
                    <div class="search-input-wrapper">
                        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        <input type="text" placeholder="Search articles..." class="search-input">
                    </div>
                    <button class="search-btn">Search</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Section -->
    @if ($featuredPosts->count() > 0 || $featuredBlogs->count() > 0)
        <section class="featured-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Featured Content</h2>
                    <p class="section-description">Handpicked articles that are trending and worth your time</p>
                </div>

                <div class="featured-grid">
                    <!-- Featured Posts -->
                    @foreach ($featuredPosts as $post)
                        <div class="featured-card">
                            @if($post->featured_image)
                                <div class="card-image">
                                    <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}">
                                    <div class="card-badge featured-badge">Featured</div>
                                </div>
                            @endif
                            <div class="card-content">
                                <h3 class="card-title">
                                    <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <div class="card-meta">
                                    <svg class="meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    {{ $post->published_at->format('M d, Y') }}
                                </div>
                                <p class="card-excerpt">{{ Str::limit($post->excerpt, 120) }}</p>
                                <a href="{{ route('post.show', $post->slug) }}" class="read-more-btn">
                                    Read More
                                    <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12,5 19,12 12,19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach

                    <!-- Featured Blogs -->
                    @foreach ($featuredBlogs as $blog)
                        <div class="featured-card">
                            @if($blog->featured_image)
                                <div class="card-image">
                                    <img src="{{ Storage::url($blog->featured_image) }}" alt="{{ $blog->title }}">
                                    <div class="card-badge blog-badge">Blog</div>
                                </div>
                            @endif
                            <div class="card-content">
                                <h3 class="card-title">
                                    <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                                </h3>
                                <div class="card-meta">
                                    <svg class="meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    {{ $blog->published_at->format('M d, Y') }}
                                </div>
                                <p class="card-excerpt">{{ Str::limit($blog->excerpt, 120) }}</p>
                                <a href="{{ route('blogs.show', $blog->slug) }}" class="read-more-btn">
                                    Read More
                                    <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12,5 19,12 12,19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Main Content -->
    <section class="main-content">
        <div class="container">
            <div class="content-grid">
                <!-- Recent Posts -->
                <div class="posts-section">
                    <h3 class="posts-title">Recent Posts</h3>
                    <div class="posts-grid">
                        @foreach($recentPosts as $post)
                            <div class="post-card">
                                @if($post->featured_image)
                                    <div class="post-image">
                                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}">
                                    </div>
                                @endif
                                <div class="post-content">
                                    <h4 class="post-title">
                                        <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h4>
                                    <div class="post-meta">
                                        <svg class="meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        {{ $post->published_at->format('M d, Y') }}
                                    </div>
                                    <p class="post-excerpt">{{ Str::limit($post->excerpt, 100) }}</p>
                                    <a href="{{ route('post.show', $post->slug) }}" class="post-read-more">
                                        Read More
                                        <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12,5 19,12 12,19"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Recent Blogs -->
                    <h3 class="posts-title">Recent Blogs</h3>
                    <div class="posts-grid">
                        @foreach($recentBlogs as $blog)
                            <div class="post-card">
                                @if($blog->featured_image)
                                    <div class="post-image">
                                        <img src="{{ Storage::url($blog->featured_image) }}" alt="{{ $blog->title }}">
                                    </div>
                                @endif
                                <div class="post-content">
                                    <h4 class="post-title">
                                        <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                                    </h4>
                                    <div class="post-meta">
                                        <svg class="meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        {{ $blog->published_at->format('M d, Y') }}
                                    </div>
                                    <p class="post-excerpt">{{ Str::limit($blog->excerpt, 100) }}</p>
                                    <a href="{{ route('blogs.show', $blog->slug) }}" class="post-read-more">
                                        Read More
                                        <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <line x1="5" y1="12" x2="19" y2="12"></line>
                                            <polyline points="12,5 19,12 12,19"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="sidebar">
                    <!-- Categories -->
                    <div class="sidebar-widget">
                        <div class="widget-header">
                            <h4 class="widget-title">
                                <svg class="widget-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"></path>
                                    <line x1="7" y1="7" x2="7.01" y2="7"></line>
                                </svg>
                                Categories
                            </h4>
                        </div>
                        <div class="widget-content">
                            @foreach($categories as $category)
                                <div class="category-item">
                                    <a href="{{ route('category.show', $category->slug) }}" class="category-link">
                                        {{ $category->name }}
                                    </a>
                                    <span class="category-count">{{ $category->posts_count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="sidebar-widget">
                        <div class="widget-header">
                            <h4 class="widget-title">Popular Tags</h4>
                        </div>
                        <div class="widget-content">
                            <div class="tags-list">
                                @foreach($popularTags as $tag)
                                    <a href="{{ route('tag.show', $tag->slug) }}" class="tag-item">
                                        {{ $tag->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Newsletter -->
                    <div class="sidebar-widget newsletter-widget">
                        <div class="widget-header">
                            <h4 class="widget-title">Stay Updated</h4>
                            <p class="widget-description">Get the latest articles delivered to your inbox</p>
                        </div>
                        <div class="widget-content">
                            <form class="newsletter-form">
                                <input type="email" placeholder="Enter your email" class="newsletter-input">
                                <button type="submit" class="newsletter-btn">Subscribe</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

