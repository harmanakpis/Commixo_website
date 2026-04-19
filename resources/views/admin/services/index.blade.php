@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Services</h3>
    <a href="{{ route('admin.services.create') }}" class="btn btn-dark">
        + Add Service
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
                    <th>Price</th>
                    <th width="170">Action</th>
                </tr>
            </thead>
            <tbody>

                @forelse($services as $service)

                    {{-- Main Category Row --}}
                    <tr class="fw-bold bg-light">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $service->name }}</td>
                        <td>{{ $service->price }}</td>
                        <td>
                            <a href="{{ route('admin.services.edit', $service) }}"
                               class="btn btn-sm btn-primary">Edit</a>

                            <form action="{{ route('admin.services.destroy', $service) }}"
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
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No Service found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

       <div class="d-flex justify-content-center mt-3">
            {{ $services->links() }}
        </div>

    </div>
</div>

@endsection