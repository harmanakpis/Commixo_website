@extends('layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">📋 My Jobs</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($jobs->count())

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Service</th>
                        <th>Location</th>
                        <th>Budget</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($jobs as $job)
                <tr>

                    <td>{{ $job->id }}</td>

                    <td>{{ $job->service->name ?? '-' }}</td>

                    <td>📍 {{ $job->location }}</td>

                    <td>
                        @if($job->budget)
                            ₹{{ number_format($job->budget) }}
                        @else
                            -
                        @endif
                    </td>

                    <!-- STATUS -->
                    <td>
                        @if($job->status == 'open')
                            <span class="badge bg-warning">Open</span>
                        @elseif($job->status == 'in_progress')
                            <span class="badge bg-info">In Progress</span>
                        @elseif($job->status == 'completed')
                            <span class="badge bg-success">Completed</span>
                        @else
                            <span class="badge bg-secondary">{{ $job->status }}</span>
                        @endif
                    </td>

                    <!-- ACTION -->
                    <td>

                        @if($job->status != 'completed')

                            <form action="{{ route('job.complete', $job->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-success btn-sm">
                                    ✅ Mark Complete
                                </button>
                            </form>

                        @else

                            <span class="text-success fw-bold">✔ Done</span>

                        @endif

                    </td>

                </tr>
                @endforeach

                </tbody>

            </table>
        </div>
    </div>

    @else

        <div class="text-center">
            <h5>No jobs posted yet 😢</h5>
        </div>

    @endif

</div>

@endsection