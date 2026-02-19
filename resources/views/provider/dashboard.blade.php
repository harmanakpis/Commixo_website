@extends('layouts.provider')

@section('content')

<h3 class="mb-4">Provider Dashboard</h3>

<div class="row">

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Status</h6>
                <h4>{{ ucfirst(auth()->user()->status) }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>City</h6>
                <h4>{{ auth()->user()->city ?? 'Not Set' }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Experience</h6>
                <h4>
                    {{ auth()->user()->experience ? auth()->user()->experience . ' Years' : 'Not Added' }}
                </h4>
            </div>
        </div>
    </div>

</div>

@endsection