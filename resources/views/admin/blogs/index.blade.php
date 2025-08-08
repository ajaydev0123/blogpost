@extends('layouts.admin')

@section('title', 'Manage Blogs - Admin Panel')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2">Manage Blogs</h1>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Create New Blog
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Views</th>
                            <th>Published</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blogs as $blog)
                        <tr>
                            <td>
                                <strong>{{ Str::limit($blog->title, 50) }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($blog->excerpt, 80) }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $blog->category->name }}</span>
                            </td>
                            <td>{{ $blog->user->name }}</td>
                            <td>
                                @if($blog->status == 'published')
                                    <span class="badge bg-success">Published</span>
                                @elseif($blog->status == 'draft')
                                    <span class="badge bg-warning">Draft</span>
                                @else
                                    <span class="badge bg-secondary">Archived</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning toggle-featured"
                                        data-blog-id="{{ $blog->id }}"
                                        data-is-featured="{{ $blog->is_featured ? 'true' : 'false' }}">
                                    @if($blog->is_featured)
                                        <i class="bi bi-star-fill"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                </button>
                            </td>
                            <td>{{ number_format($blog->views_count) }}</td>
                            <td>
                                {{ $blog->published_at ? $blog->published_at->format('M d, Y') : '-' }}
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.blogs.show', $blog) }}"
                                       class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.blogs.edit', $blog) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.blogs.destroy', $blog) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <p class="mb-0">No blogs found.</p>
                                <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary mt-2">
                                    Create Your First Blog
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($blogs->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $blogs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.toggle-featured').forEach(button => {
    button.addEventListener('click', function() {
        const blogId = this.dataset.blogId;
        const isFeatured = this.dataset.isFeatured === 'true';

        fetch(`/admin/blogs/${blogId}/toggle-featured`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const icon = this.querySelector('i');
                if (data.is_featured) {
                    icon.className = 'bi bi-star-fill';
                    this.dataset.isFeatured = 'true';
                } else {
                    icon.className = 'bi bi-star';
                    this.dataset.isFeatured = 'false';
                }
            }
        });
    });
});
</script>
@endsection
