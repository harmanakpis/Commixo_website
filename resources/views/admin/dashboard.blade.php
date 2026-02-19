@extends('layouts.admin')

@section('content')

<h3 class="mb-4">Admin Dashboard</h3>

<div class="row">

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Total Providers</h6>
                <h3>{{ \App\Models\User::where('role','provider')->count() }}</h3>
            </div>
        </div>
    </div>

</div>

@endsection