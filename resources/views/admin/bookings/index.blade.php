@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Bookings</h4>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Provider</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($bookings as $booking)

                    <tr>

                        <td>{{ $booking->id }}</td>

                        <td>{{ $booking->customer_name }}</td>

                        <td>{{ $booking->phone }}</td>

                        <td>{{ $booking->provider->name ?? '-' }}</td>

                        <td>{{ $booking->service_name ?? '-' }}</td>

                        <td>{{ $booking->booking_date }}</td>

                        <td>
                            <span class="badge 
                                @if($booking->status=='pending') bg-warning
                                @elseif($booking->status=='accepted') bg-primary
                                @elseif($booking->status=='completed') bg-success
                                @else bg-danger
                                @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>

                        <td>

                            <a href="{{ route('admin.bookings.show',$booking->id) }}"
                               class="btn btn-sm btn-outline-primary">
                               View
                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection