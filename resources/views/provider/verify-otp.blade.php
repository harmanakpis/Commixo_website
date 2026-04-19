@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">

    <h4>🔐 Verify Email</h4>

    <form method="POST" action="{{ route('provider.verify.otp.post') }}">
        @csrf

        <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">

        <input type="text" name="otp" class="form-control w-50 mx-auto mb-3" placeholder="Enter OTP">

        <button class="btn btn-primary">Verify</button>
    </form>

</div>
@endsection