@extends('layouts.admin')

@section('title', 'Edit Tag - Admin Panel')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Main Content --}}
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2">Edit Tag: {{ $tag->name }}</h1>
                <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">Back to Tags</a>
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
                    <form action="{{ route('admin.tags.update', $tag) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Tag Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $tag->name) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Tag</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
