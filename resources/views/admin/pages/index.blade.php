@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Pages</h2>

    <a href="{{ route('admin.pages.create') }}" class="btn btn-danger mb-3">Add Page</a>

    <table class="table">
        <tr>
            <th>Title</th>
            <th>Slug</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        @foreach($pages as $page)
        <tr>
            <td>{{ $page->title }}</td>
            <td>{{ $page->slug }}</td>
            <td>{{ $page->status ? 'Active' : 'Inactive' }}</td>
            <td>
                <a href="{{ route('admin.pages.edit',$page->id) }}" class="btn btn-sm btn-primary">Edit</a>

                <form action="{{ route('admin.pages.destroy',$page->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>
</div>
@endsection