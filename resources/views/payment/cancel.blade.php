@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h2 class="text-danger">❌ Payment Cancelled</h2>
    <p>Your payment was not completed.</p>

    <a href="/" class="btn btn-warning mt-3">
        Try Again
    </a>
</div>
@endsection