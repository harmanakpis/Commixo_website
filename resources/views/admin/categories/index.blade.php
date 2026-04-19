@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Categories</h3>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-dark">
        + Add Category
    </a>
</div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th width="170">Action</th>
                </tr>
            </thead>
            <tbody>

                @forelse($categories as $category)

                    {{-- Main Category Row --}}
                    <tr class="fw-bold bg-light">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Subcategories --}}
                    @foreach($category->children ?? [] as $child)
                        <tr>
                            <td></td>
                            <td class="ps-4">
                                — {{ $child->name }}
                            </td>
                            <td>{{ $child->slug }}</td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $child) }}"
                                   class="btn btn-sm btn-primary">Edit</a>

                                <form action="{{ route('admin.categories.destroy', $child) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No categories found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

        {{ $categories->links() }}

    </div>
</div>

@endsection