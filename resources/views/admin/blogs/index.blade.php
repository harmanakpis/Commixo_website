@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">📘 Blog Management</h4>

        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">
            + Add Blog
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
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($blogs as $key => $blog)

                        <tr>

                            <td>{{ $key + 1 }}</td>

                            <!-- IMAGE -->
                            <td>
                                @if($blog->image)
                                    <img src="{{ asset($blog->image) }}" 
                                         style="width:60px; height:60px; object-fit:cover; border-radius:8px;">
                                @else
                                    <span class="text-muted small">No Image</span>
                                @endif
                            </td>

                            <!-- TITLE -->
                            <td>
                                <p class="mb-0 fw-semibold">{{ $blog->title }}</p>
                                <small class="text-muted">{{ $blog->slug }}</small>
                            </td>

                            <!-- STATUS -->
                            <td>
                                @if($blog->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <!-- DATE -->
                            <td>
                                {{ $blog->created_at->format('d M Y') }}
                            </td>

                            <!-- ACTIONS -->
                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('blog.show', $blog->slug) }}" 
                                       target="_blank"
                                       class="btn btn-sm btn-outline-info">
                                       View
                                    </a>

                                    <a href="{{ route('admin.blog.edit', $blog->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                       Edit
                                    </a>

                                    <form action="{{ route('admin.blog.delete', $blog->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Delete this blog?')">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                No blogs found
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $blogs->links() }}
            </div>

        </div>
    </div>

</div>

@endsection