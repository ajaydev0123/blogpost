@extends('layouts.admin')

@section('title', 'Manage Posts - Admin Panel')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Admin Sidebar --}}
        {{-- <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    Admin Menu
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-dark">Dashboard</a></li>
                    <li class="list-group-item"><a href="{{ route('admin.posts.index') }}" class="text-decoration-none text-primary">Manage Posts</a></li>
                    <li class="list-group-item"><a href="{{ route('admin.categories.index') }}" class="text-decoration-none text-dark">Manage Categories</a></li>
                    <li class="list-group-item"><a href="{{ route('admin.tags.index') }}" class="text-decoration-none text-dark">Manage Tags</a></li>
                    <li class="list-group-item"><a href="{{ route('admin.comments.index') }}" class="text-decoration-none text-dark">Manage Comments</a></li>
                </ul>
            </div>
        </div> --}}

        {{-- Main Content --}}
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2">Manage Posts</h1>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Create New Post</a>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Author</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Featured</th>
                                    <th scope="col">Created At</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($posts as $post)
                                    <tr>
                                        <th scope="row">{{ $post->id }}</th>
                                        <td>{{ Str::limit($post->title, 40) }}</td>
                                        <td>{{ $post->user->name }}</td>
                                        <td><span class="badge bg-secondary">{{ $post->category->name }}</span></td>
                                        <td>
                                            @if($post->status == 'published')
                                                <span class="badge bg-success">Published</span>
                                            @elseif($post->status == 'draft')
                                                <span class="badge bg-warning text-dark">Draft</span>
                                            @else
                                                <span class="badge bg-info">Archived</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.posts.toggle-featured', $post) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $post->is_featured ? 'btn-success' : 'btn-outline-secondary' }}">
                                                    {{ $post->is_featured ? 'Yes' : 'No' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>{{ $post->created_at->format('d M, Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.posts.show', $post) }}" class="btn btn-sm btn-info">View</a>
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No posts found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination Links --}}
                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
