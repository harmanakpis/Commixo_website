@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h2 class="text-success">✅ Payment Successful</h2>
    <p>Your payment was successful. Your account will be upgraded shortly.</p>

    <a href="{{ route('provider.dashboard') }}" class="btn btn-primary mt-3">
        Go to Dashboard
    </a>
</div>
@endsection