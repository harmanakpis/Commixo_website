@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Provider Details</h3>

        <div>
            <a href="{{ route('admin.providers.edit', $provider->id) }}"
               class="btn btn-primary btn-sm">
                Edit
            </a>

            <a href="{{ route('admin.providers.index') }}"
               class="btn btn-secondary btn-sm">
                Back
            </a>
        </div>
    </div>

    <div class="row">

        <!-- Left Profile Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">

                    <!-- Avatar -->
                    <div class="mb-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto"
                             style="width:100px;height:100px;font-size:32px;">
                            {{ strtoupper(substr($provider->name, 0, 1)) }}
                        </div>
                    </div>

                    <h5 class="fw-bold">{{ $provider->name }}</h5>
                    <p class="text-muted">{{ $provider->email }}</p>

                    <span class="badge bg-success">
                        {{ ucfirst($provider->role) }}
                    </span>

                </div>
            </div>
        </div>

        <!-- Right Info Card -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="mb-3">Account Information</h5>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">User ID:</div>
                        <div class="col-md-8">{{ $provider->id }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Name:</div>
                        <div class="col-md-8">{{ $provider->name }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Email:</div>
                        <div class="col-md-8">{{ $provider->email }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Joined At:</div>
                        <div class="col-md-8">
                            {{ $provider->created_at->format('d M Y, h:i A') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">Last Updated:</div>
                        <div class="col-md-8">
                            {{ $provider->updated_at->format('d M Y, h:i A') }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection