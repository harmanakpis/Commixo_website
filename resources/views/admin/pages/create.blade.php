@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Add Page</h2>

    <form action="{{ route('admin.pages.store') }}" method="POST">
        @csrf

        <input type="text" name="title" class="form-control mb-3" placeholder="Title">

        <textarea name="content"  id="editor"  class="form-control mb-3" rows="6" placeholder="Content"></textarea>

        <select name="status" class="form-control mb-3">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>

        <button class="btn btn-danger">Save</button>
    </form>
</div>

@endsection