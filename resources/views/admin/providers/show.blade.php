@extends('layouts.admin')

@section('content')

<style>
.card-hover:hover {
    transform: translateY(-3px);
    transition: 0.2s;
}
.stat-card {
    border-radius: 12px;
    color: #fff;
}
.bg-gradient-blue { background: linear-gradient(45deg,#4facfe,#00f2fe); }
.bg-gradient-green { background: linear-gradient(45deg,#43e97b,#38f9d7); }
.bg-gradient-orange { background: linear-gradient(45deg,#fa709a,#fee140); }
.bg-gradient-dark { background: linear-gradient(45deg,#434343,#000000); }
</style>

<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">👤 Provider Details</h3>

        <div>
            <a href="{{ route('admin.providers.edit', $provider->id) }}" class="btn btn-primary btn-sm">
                ✏️ Edit
            </a>

            <a href="{{ route('admin.providers.index') }}" class="btn btn-secondary btn-sm">
                ⬅ Back
            </a>
        </div>
    </div>

    <!-- 🔥 STATS -->
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card stat-card bg-gradient-blue text-center p-3 card-hover">
                <h6>👁️ Total Views</h6>
                <h3>{{ $provider->views_count ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card bg-gradient-green text-center p-3 card-hover">
                <h6>📱 Devices</h6>
                <h5>Mobile: {{ $mobileViews ?? 0 }}</h5>
                <h5>Desktop: {{ $desktopViews ?? 0 }}</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card bg-gradient-orange text-center p-3 card-hover">
                <h6>🌍 Top Country</h6>
                <h5>{{ $topCountry ?? 'N/A' }}</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card bg-gradient-dark text-center p-3 card-hover">
                <h6>Status</h6>
                <h5>{{ ucfirst($provider->status) }}</h5>
            </div>
        </div>

    </div>

    <div class="row">

        <!-- PROFILE -->
        <div class="col-md-4">
            <div class="card shadow border-0 text-center card-hover">
                <div class="card-body">

                    <img src="{{ $provider->profile_photo ? asset($provider->profile_photo) : 'https://ui-avatars.com/api/?name='.$provider->name }}"
                         class="rounded-circle mb-3"
                         width="120" height="120"
                         style="object-fit:cover;">

                    <h5 class="fw-bold">{{ $provider->name }}</h5>
                    <p class="text-muted">{{ $provider->email }}</p>

                    <p>📍 {{ $provider->city ?? 'N/A' }}</p>

                    <span class="badge bg-success px-3 py-2">
                        {{ ucfirst($provider->status) }}
                    </span>

                </div>
            </div>
        </div>

        <!-- DETAILS -->
        <div class="col-md-8">
            <div class="card shadow border-0 card-hover">
                <div class="card-body">

                    <h5 class="mb-3">📋 Account Info</h5>

                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">User ID</div>
                        <div class="col-md-8">{{ $provider->id }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Joined</div>
                        <div class="col-md-8">
                            {{ $provider->created_at->format('d M Y') }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4 fw-bold">Last Updated</div>
                        <div class="col-md-8">
                            {{ $provider->updated_at->diffForHumans() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- 🔥 VIEW ANALYTICS TABLE -->
    <div class="card shadow border-0 mt-4">
        <div class="card-body">

            <h5 class="mb-3">📊 View Analytics</h5>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>IP</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Device</th>
                        <th>Source</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($provider->views as $view)
                    <tr>
                        <td>{{ $view->ip }}</td>
                        <td>{{ $view->city ?? '-' }}</td>
                        <td>{{ $view->country ?? '-' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $view->device }}</span>
                        </td>
                        <td>
                            <small>{{ $view->source ?? 'Direct' }}</small>
                        </td>
                        <td>{{ $view->created_at->format('d M, h:i A') }}</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection