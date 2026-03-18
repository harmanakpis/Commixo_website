@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-4">
        {{ $category->name }} Services
    </h2>

    <div class="row">

        @forelse($providers as $provider)

        <div class="col-md-3 mb-4">

            <div class="card shadow-sm">

                <div class="card-body text-center">

                    <h5>{{ $provider->name }}</h5>

                    <p class="text-muted">
                        {{ $provider->city ?? '' }}
                    </p>

                    <a href="{{ route('providers.show',$provider->id) }}" class="btn btn-outline-primary btn-sm">
                        View Profile
                    </a>

                </div>

            </div>

        </div>

        @empty

        <p>No providers found</p>

        @endforelse

    </div>

</div>

@endsection