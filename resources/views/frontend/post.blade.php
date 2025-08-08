@extends('layouts.app')

@section('title', $post->meta_data['title'] ?? $post->title)
@section('meta_description', $post->meta_data['description'] ?? $post->excerpt)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Post Content -->
            <article class="mb-5">
                @if($post->featured_image)
                <img src="{{ Storage::url($post->featured_image) }}"
                     class="img-fluid rounded mb-4" alt="{{ $post->title }}">
                @endif

                <div class="mb-3">
                    <span class="badge bg-primary">{{ $post->category->name }}</span>
                    @if($post->is_featured)
                    <span class="badge bg-warning text-dark">Featured</span>
                    @endif
                </div>

                <h1 class="mb-3">{{ $post->title }}</h1>

                <div class="text-muted mb-4">
                    <small>
                        By {{ $post->user->name }} •
                        Published on {{ $post->published_at->format('F d, Y') }} •
                        {{ $post->views_count }} views
                    </small>
                </div>

                <div class="mb-4">
                    @foreach($post->tags as $tag)
                    <a href="{{ route('tag.show', $tag->slug) }}"
                       class="badge bg-light text-dark text-decoration-none me-1">
                        #{{ $tag->name }}
                    </a>
                    @endforeach
                </div>

                <div class="post-content">
                    {!! $post->content !!}
                </div>
            </article>

            <!-- Comments Section -->
            <div class="comments-section">
                <h4>Comments ({{ $post->approvedComments->count() }})</h4>

                <!-- Comment Form -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Leave a Comment</h5>
                        <form action="{{ route('comment.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="post_id" value="{{ $post->id }}">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="author_name" class="form-label">Name *</label>
                                    <input type="text" class="form-control" id="author_name"
                                           name="author_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="author_email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="author_email"
                                           name="author_email" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">Comment *</label>
                                <textarea class="form-control" id="content" name="content"
                                          rows="4" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Post Comment</button>
                        </form>
                    </div>
                </div>

                <!-- Display Comments -->
                @foreach($post->approvedComments->whereNull('parent_id') as $comment)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-1">{{ $comment->author_name }}</h6>
                            <small class="text-muted">{{ $comment->created_at->format('M d, Y') }}</small>
                        </div>
                        <p class="mb-2">{{ $comment->content }}</p>

                        <!-- Replies -->
                        @if($comment->replies->where('is_approved', true)->count() > 0)
                        <div class="ms-4 mt-3">
                            @foreach($comment->replies->where('is_approved', true) as $reply)
                            <div class="card">
                                <div class="card-body py-2">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-1">{{ $reply->author_name }}</h6>
                                        <small class="text-muted">{{ $reply->created_at->format('M d, Y') }}</small>
                                    </div>
                                    <p class="mb-0">{{ $reply->content }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Related Posts -->
            @if($relatedPosts->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Related Posts</h5>
                </div>
                <div class="card-body">
                    @foreach($relatedPosts as $relatedPost)
                    <div class="mb-3">
                        <h6>
                            <a href="{{ route('post.show', $relatedPost->slug) }}"
                               class="text-decoration-none">
                                {{ Str::limit($relatedPost->title, 60) }}
                            </a>
                        </h6>
                        <small class="text-muted">
                            {{ $relatedPost->published_at->format('M d, Y') }}
                        </small>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
