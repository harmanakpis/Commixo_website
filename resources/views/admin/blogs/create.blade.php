@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <h4 class="mb-4">Create Blog</h4>

    <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Title -->
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <!-- Short Description -->
        <div class="mb-3">
            <label>Short Description</label>
            <textarea name="excerpt" class="form-control" rows="2"></textarea>
        </div>

        <!-- Content -->
        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5" required></textarea>
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">
            Save Blog
        </button>

    </form>

</div>

@endsection