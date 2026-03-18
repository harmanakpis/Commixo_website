@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row">

        <div class="col-md-4 text-center">

            <img src="{{ $provider->profile_photo_url ?? asset('images/default-user.png') }}"
                class="rounded-circle mb-3" width="120">

            <h4>{{ $provider->name }}</h4>

            <p class="text-muted">
                {{ $provider->city ?? '' }}
            </p>

        </div>

        <div class="col-md-8">

            <h5>Services</h5>

            <ul>
                @foreach($provider->categories as $category)
                <li>{{ $category->name }}</li>
                @endforeach
            </ul>

            <a href="#" class="btn btn-primary">
                Book Service
            </a>

        </div>

    </div>

</div>

@endsection