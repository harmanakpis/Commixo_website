@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="hero-section text-white text-center">
    <div class="container">

        <h1 class="display-4 fw-bold mb-3">
           Find Local Service Providers Near You
        </h1>

        <p class="lead mb-4">
            Plumber, Electrician, Gardener & more
        </p>

        <form class="row justify-content-center g-2">

            <div class="col-md-4">
                <input type="text" class="form-control form-control-lg" placeholder="What are you looking for?">
            </div>

            <div class="col-md-3">
                <input type="text" class="form-control form-control-lg" placeholder="Enter Location">
            </div>

            <div class="col-md-2">
                <button class="btn btn-warning btn-lg w-100 fw-semibold shadow">
                    Search
                </button>
            </div>

        </form>

    </div>
</section>


<!-- CATEGORIES -->
<section class="py-5">
    <div class="container">

        <h2 class="text-center fw-bold mb-5">
            Popular Services
        </h2>

        <div class="row">

            @foreach($categories as $category)
            <div class="col-md-3 mb-4">

                <a href="{{ route('services.category',$category->slug) }}" class="text-decoration-none">

                    <div class="card service-card text-center">

                        <div class="card-body">

                            <div class="service-icon mb-3">
                                <i class="bi {{ $category->icon }}"></i>
                            </div>

                            <h5 class="fw-bold">
                                {{ $category->name }}
                            </h5>

                        </div>

                    </div>

                </a>

            </div>
            @endforeach

        </div>

    </div>
</section>


<!-- HOW IT WORKS (FULL WIDTH) -->
<section class="how-it-works">

    <div class="how-bg">

        <div class="container">
            <h2 class="section-title text-center mb-5">How It Works</h2>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="how-card customer">
                        <h4>For Customers</h4>

                        <div class="step">
                            <div class="step-icon">1</div>
                            <p>Search a service or post a job</p>
                        </div>

                        <div class="step">
                            <div class="step-icon">2</div>
                            <p>Compare local providers</p>
                        </div>

                        <div class="step">
                            <div class="step-icon">3</div>
                            <p>Contact directly</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="how-card provider">
                        <h4>For Service Providers</h4>

                        <div class="step">
                            <div class="step-icon">1</div>
                            <p>Create a profile</p>
                        </div>

                        <div class="step">
                            <div class="step-icon">2</div>
                            <p>Add your services</p>
                        </div>

                        <div class="step">
                            <div class="step-icon">3</div>
                            <p>Get leads from nearby customers</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>


<!-- FEATURED PROVIDERS -->
<section class="bg-light py-5">
    <div class="container">

        <h2 class="text-center fw-bold mb-5">
            Featured Providers
        </h2>

        <div class="row">

            @foreach($providers as $provider)
            <div class="col-md-3 mb-4">

                <div class="card provider-card text-center">

                    <div class="card-body">

                        <img src="{{ asset('storage/' . ($provider->profile_photo ?? 'providers/user1.png')) }}"
                             class="provider-img mb-3">

                        <h5 class="fw-bold">
                            {{ $provider->name }}
                        </h5>

                        <p class="text-muted small">
                            {{ $provider->city ?? '' }}
                        </p>

                        <a href="{{ route('providers.show',$provider->id) }}" class="btn btn-primary btn-sm">
                            View Profile
                        </a>

                    </div>

                </div>

            </div>
            @endforeach

        </div>

    </div>
</section>

@endsection