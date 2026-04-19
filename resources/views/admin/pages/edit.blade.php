@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Edit Page</h2>

    <form action="{{ route('admin.pages.update',$page->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $page->title }}" class="form-control mb-3">

        <textarea name="content"  id="editor" class="form-control mb-3">{{ $page->content }}</textarea>

        <select name="status" class="form-control mb-3">
            <option value="1" {{ $page->status ? 'selected' : '' }}>Active</option>
            <option value="0" {{ !$page->status ? 'selected' : '' }}>Inactive</option>
        </select>

        <button class="btn btn-danger">Update</button>
    </form>
</div>
@endsection