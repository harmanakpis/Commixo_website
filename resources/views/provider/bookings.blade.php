@extends('layouts.provider')

@section('content')

<div class="container py-4">

    <h3 class="mb-4 fw-bold">📅 Booking Requests</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">

        @forelse($bookings as $booking)

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <!-- TOP -->
                    <div class="d-flex justify-content-between align-items-start mb-2">

                        <div>
                            <h5 class="mb-1">{{ $booking->customer_name }}</h5>
                        </div>

                        <!-- STATUS -->
                        @if($booking->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($booking->status == 'accepted')
                            <span class="badge bg-success">Accepted</span>
                        @elseif($booking->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @elseif($booking->status == 'completed')
                            <span class="badge bg-primary">Completed</span>
                        @endif

                    </div>

                    <hr>

                    <!-- DETAILS -->
                    <div class="mb-2">
                        <i class="bi bi-calendar-event text-danger me-2"></i>
                        <strong>{{ $booking->booking_date }}</strong> at {{ $booking->booking_time }}
                    </div>

                    <!-- PHONE -->
                    @if($booking->phone)
                    <div class="mb-2">
                        <i class="bi bi-telephone text-success me-2"></i>
                        <a href="tel:{{ $booking->phone }}">
                            {{ $booking->phone }}
                        </a>
                    </div>
                    @endif

                    <!-- ADDRESS -->
                    <div class="mb-2">
                        <i class="bi bi-geo-alt text-primary me-2"></i>
                        <span>{{ $booking->address }}</span>
                    </div>

                    <!-- MAP BUTTON -->
                    <a href="https://www.google.com/maps?q={{ urlencode($booking->address) }}"
                       target="_blank"
                       class="btn btn-sm btn-outline-dark mb-2">
                        📍 View on Map
                    </a>

                    <!-- NOTES -->
                    @if($booking->notes)
                    <div class="alert alert-light small">
                        💬 {{ $booking->notes }}
                    </div>
                    @endif

                </div>

                <!-- ACTIONS -->
                <div class="card-footer bg-white border-0 text-end">

                    @if($booking->status == 'pending')

                        <form action="{{ route('booking.accept', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-success btn-sm">Accept</button>
                        </form>

                        <form action="{{ route('booking.reject', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>

                    @elseif($booking->status == 'accepted')

                        <form action="{{ route('booking.complete', $booking->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary btn-sm">Mark Completed</button>
                        </form>

                    @endif

                </div>

            </div>
        </div>

        @empty
            <div class="text-center text-muted">
                No bookings yet
            </div>
        @endforelse

    </div>

</div>

@endsection