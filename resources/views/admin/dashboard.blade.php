@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $stats['total_posts'] }}</h5>
                <p class="card-text">Total Posts</p>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $stats['published_posts'] }}</h5>
                <p class="card-text">Published</p>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-3">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $stats['draft_posts'] }}</h5>
                <p class="card-text">Drafts</p>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $stats['total_categories'] }}</h5>
                <p class="card-text">Categories</p>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-3">
        <div class="card bg-danger text-white h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $stats['pending_comments'] }}</h5>
                <p class="card-text">Pending</p>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-4 col-md-4 col-6 mb-3">
        <div class="card bg-secondary text-white h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $stats['total_users'] }}</h5>
                <p class="card-text">Users</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Posts -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Posts</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPosts as $post)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.posts.show', $post) }}" title="{{ $post->title }}">
                                        {{ Str::limit($post->title, 35) }}
                                    </a>
                                </td>
                                <td>{{ $post->category->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $post->status === 'published' ? 'success' : ($post->status === 'draft' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                </td>
                                <td>{{ $post->views_count }}</td>
                                <td>{{ $post->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">No recent posts found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Comments -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Pending Comments</h5>
            </div>
            <div class="card-body">
                @forelse($pendingComments as $comment)
                <div class="border-bottom pb-2 mb-2">
                    <p class="small mb-1">
                        <strong>{{ $comment->author_name }}</strong> on
                        <a href="{{ route('post.show', $comment->post->slug) }}" target="_blank">
                            {{ Str::limit($comment->post->title, 20) }}
                        </a>
                    </p>
                    <p class="small text-muted mb-1 fst-italic">"{{ Str::limit($comment->content, 60) }}"</p>
                    <div class="mt-1">
                        <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                        </form>
                        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-muted">No pending comments.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
