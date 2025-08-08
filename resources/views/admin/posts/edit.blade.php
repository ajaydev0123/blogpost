@extends('layouts.admin')

@section('title', 'Edit Post - Admin Panel')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Main Content --}}
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2">Edit Post</h1>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Back to Posts</a>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- Important for updating a resource --}}

                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $post->title) }}" required>
                        </div>

                        {{-- Excerpt --}}
                        <div class="mb-3">
                            <label for="excerpt" class="form-label">Excerpt</label>
                            <textarea class="form-control" id="excerpt" name="excerpt" rows="3" required>{{ old('excerpt', $post->excerpt) }}</textarea>
                        </div>

                        {{-- Content with CKEditor --}}
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control" id="content" name="content" rows="10" style="display: none;">{{ old('content', $post->content) }}</textarea>
                            <div id="content-editor"></div>
                        </div>

                        <div class="row">
                            {{-- Category --}}
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="archived" {{ old('status', $post->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                            </div>
                        </div>

                        {{-- Tags --}}
                        <div class="mb-3">
                            <label for="tags" class="form-label">Tags (Optional)</label>
                            <select class="form-select" id="tags" name="tags[]" multiple>
                                @php
                                    $postTagIds = old('tags', $post->tags->pluck('id')->toArray());
                                @endphp
                                @foreach($tags as $tag)
                                    <option value="{{ $tag->id }}" {{ in_array($tag->id, $postTagIds) ? 'selected' : '' }}>
                                        {{ $tag->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Hold Ctrl (or Cmd on Mac) to select multiple tags.</small>
                        </div>

                        {{-- Featured Image --}}
                        <div class="mb-3">
                            <label for="featured_image" class="form-label">Featured Image (Optional)</label>
                            <input class="form-control" type="file" id="featured_image" name="featured_image" accept="image/*">
                            @if($post->featured_image)
                                <div class="mt-2">
                                    <small>Current Image:</small>
                                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="img-thumbnail mt-1" width="200">
                                </div>
                            @endif
                        </div>

                        {{-- Is Featured --}}
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                Mark as Featured Post
                            </label>
                        </div>

                        <hr>

                        {{-- SEO Meta Data --}}
                        <h4 class="h5">SEO Meta Data (Optional)</h4>
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $post->meta_data['title'] ?? '') }}" maxlength="60">
                            <small class="form-text text-muted">Recommended length: up to 60 characters.</small>
                        </div>
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" id="meta_description" name="meta_description" rows="2" maxlength="160">{{ old('meta_description', $post->meta_data['description'] ?? '') }}</textarea>
                            <small class="form-text text-muted">Recommended length: up to 160 characters.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script src="{{ asset('js/ckeditor.js') }}"></script>
@endpush
