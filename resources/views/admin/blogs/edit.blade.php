@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <h4 class="mb-4">Edit Blog</h4>

    <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Title -->
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control"
                   value="{{ $blog->title }}" required>
        </div>

        <!-- Short Description -->
        <div class="mb-3">
            <label>Short Description</label>
            <textarea name="excerpt" class="form-control" rows="2">{{ $blog->excerpt }}</textarea>
        </div>

        <!-- Content -->
        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5" required>{{ $blog->content }}</textarea>
        </div>

        <!-- Current Image -->
        @if($blog->image)
        <div class="mb-3">
            <label>Current Image</label><br>
            <img src="{{ asset($blog->image) }}"
                 style="width:120px; height:80px; object-fit:cover; border-radius:6px;">
        </div>
        @endif

        <!-- New Image -->
        <div class="mb-3">
            <label>Change Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" {{ $blog->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$blog->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">
            Update Blog
        </button>

    </form>

</div>

@endsection