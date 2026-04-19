@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Providers</h3>
    </div>

    <!-- Providers Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <!-- Search (optional future use) -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" class="form-control"
                           placeholder="Search providers...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>View</th>
                            <th>Bookings</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($providers as $provider)
                            <tr>
                                <td>{{ $provider->id }}</td>
                                <td>
                                    <strong>{{ $provider->name }}</strong>
                                </td>
                                <td>{{ $provider->email }}</td>
                                <td>{{ $provider->created_at->format('d M Y') }}</td>
                                <td>{{ $provider->city }}</td>
                                <td>
                                    <span class="badge 
                                        @if($provider->status=='active') bg-success
                                        @elseif($provider->status=='pending') bg-warning
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst($provider->status) }}
                                    </span>
                                </td>
                            <td>
                                <span class="badge bg-light text-dark">
                                    👁️ {{ $provider->total_views }}
                                </span>
                            </td>
                                <td>
                                    <div>
                                        <span class="badge bg-primary">
                                            📅 {{ $provider->bookings_count }}
                                        </span>

                                        <div class="small text-muted mt-1">
                                            ✔ {{ $provider->completed_bookings }} |
                                            ⏳ {{ $provider->pending_bookings }}
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">

                                @if($provider->status == 'pending')

                                <a href="{{ route('admin.providers.approve',$provider->id) }}"
                                class="btn btn-sm btn-success">
                                Approve
                                </a>

                                <a href="{{ route('admin.providers.reject',$provider->id) }}"
                                class="btn btn-sm btn-danger">
                                Reject
                                </a>

                                @endif

                                @if($provider->status == 'active')

                                <a href="{{ route('admin.providers.suspend',$provider->id) }}"
                                class="btn btn-sm btn-warning">
                                Suspend
                                </a>

                                @endif
                                
                                    <a href="{{ route('admin.providers.show', $provider->id) }}"
                                       class="btn btn-sm btn-outline-info">
                                        View
                                    </a>

                                    <a href="{{ route('admin.providers.edit', $provider->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $provider->id }}">
                                        Delete
                                    </button>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No providers found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $providers->links() }}
            </div>

        </div>
    </div>
@foreach($providers as $provider)

<div class="modal fade"
     id="deleteModal{{ $provider->id }}"
     tabindex="-1"
     aria-hidden="true">

  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Confirm Delete</h5>
        <button type="button"
                class="btn-close"
                data-bs-dismiss="modal">
        </button>
      </div>

      <div class="modal-body">
        Are you sure you want to delete
        <strong>{{ $provider->name }}</strong>?
      </div>

      <div class="modal-footer">

        <form action="{{ route('admin.providers.destroy', $provider->id) }}"
              method="POST">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger">
                Yes, Delete
            </button>
        </form>

        <button type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal">
            Cancel
        </button>

      </div>

    </div>
  </div>

</div>

@endforeach
</div>

@endsection