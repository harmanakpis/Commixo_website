@extends('layouts.app')

@section('content')
<div class="text-center mt-5">
    <h1 class="mb-3">Service Marketplace</h1>
    <p class="lead">Find trusted service providers in your city</p>

    <a href="{{ route('register') }}" class="btn btn-primary me-2">
        Become a Provider
    </a>

    <a href="{{ route('login') }}" class="btn btn-outline-dark">
        Login
    </a>
</div>
@endsection