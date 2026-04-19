@extends('layouts.provider')

@section('content')

<div class="container py-4">

    <h3 class="mb-4 fw-bold">📅 Jobs Posted</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($jobs->count() > 0)

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Location</th>
                        <th>Budget</th>
                        <th>Description</th>
                        <th>Posted</th>
                        <th>Contact</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($jobs as $job)
                    <tr>

                        <!-- ID -->
                        <td>{{ $job->id }}</td>

                        <!-- USER INFO -->
                        <td>
                            <strong>{{ $job->user->name ?? 'N/A' }}</strong><br>
                            <small class="text-muted">
                                📧 {{ $job->user->email ?? '-' }} <br>
                                📞 {{ $job->user->phone ?? '-' }}
                            </small>
                        </td>

                        <!-- SERVICE -->
                        <td>
                            {{ $job->service->name ?? '-' }}
                        </td>

                        <!-- LOCATION -->
                        <td>
                            📍 {{ $job->location ?? 'N/A' }}
                        </td>

                        <!-- BUDGET -->
                        <td>
                            @if($job->budget)
                                ₹{{ number_format($job->budget) }}
                            @else
                                -
                            @endif
                        </td>

                        <!-- DESCRIPTION -->
                        <td style="max-width: 200px;">
                            {{ Str::limit($job->description, 60) }}
                        </td>

                        <!-- TIME -->
                        <td>
                            {{ $job->created_at->diffForHumans() }}
                        </td>
                       <td>

                        @if($job->status == 'closed')

                            <!-- ✅ Job Closed -->
                            <span class="badge bg-success">✔ Job Closed</span>

                        @elseif(auth()->user()->plan == 'paid')

                            <!-- WhatsApp -->
                            @if($job->user->phone)
                                <a href="https://wa.me/{{ $job->user->phone }}"
                                target="_blank"
                                class="btn btn-success btn-sm mb-1">
                                💬 WhatsApp
                                </a>
                            @endif

                            <!-- Call -->
                            @if($job->user->phone)
                                <a href="tel:{{ $job->user->phone }}"
                                class="btn btn-primary btn-sm">
                                📞 Call
                                </a>
                            @endif

                        @else

                            <!-- Not Paid -->
                            <a href="#" class="btn btn-warning btn-sm">
                                🔒 Unlock Contact
                            </a>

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
        <h5>No jobs available 😢</h5>
    </div>

    @endif

</div>

@endsection