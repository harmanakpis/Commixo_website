
@extends('layouts.app')

@section('content')

   <!-- Hero Section -->
    <section style="background: linear-gradient(135deg, #4e73df, #1cc88a); padding: 60px 0; color: #FFFFFF;">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Browse Services</h1>
            <p class="fs-5 mb-4">Find the right professional for any job. Over 200 service types available.</p>
        </div>
    </section>
 
    <!-- Categories Grid -->
    <section style="padding: 80px 0; background-color: #FFFFFF;">
        <div class="container">
          <div class="row g-4" id="categoriesGrid">

@foreach($categories as $category)

<div class="col-lg-4 col-md-6 d-flex">

    <div class="card category-card w-100">

        <!-- HEADER -->
        <div class="card-header text-center category-header">

            <div class="cat-icon {{ $category->class }}">
                <i class="bi {{ $category->icon ?? 'bi-grid' }}"></i>
            </div>

        </div>

        <!-- BODY -->
        <div class="card-body d-flex flex-column">

            <h5 class="fw-bold text-center">{{ $category->name }}</h5>

            <p class="text-muted small text-center description mb-0">
                {{ $category->description ?? 'Professional services available' }}
            </p>

            <!-- SUBCATEGORIES -->
            <div class="flex-grow-1">

                @if($category->children->count())
                <div class="section-box">
                    <p class="small text-muted fw-bold">Services:</p>

                    @foreach($category->children->take(3) as $child)
                        <a href="{{ route('services.category', $category->slug) }}" class="subcategory-link">
                            <i class="bi bi-chevron-right"></i> {{ $child->slug }}
                        </a>
                    @endforeach
                </div>
                @endif

                <!-- PROVIDERS -->
                @if($category->users->count())
                <!-- <div class="section-box">
                    <p class="small text-muted fw-bold">Top Providers:</p>

                    @foreach($category->users->take(2) as $provider)
                        <div class="provider-row">
                            <div class="provider-avatar">
                                {{ strtoupper(substr($provider->name,0,2)) }}
                            </div>

                            <div>
                                <p class="mb-0 small fw-semibold">
                                    {{ $provider->business_name ?? $provider->name }}
                                </p>
                                <span class="text-warning small">★ 4.5</span>
                            </div>
                        </div>
                    @endforeach
                </div> -->
                @endif

            </div>

         
            <!-- <a href="{{ route('services.category', $category->slug) }}"
               class="btn btn-primary w-100 mt-3">
               View Providers
            </a> -->

        </div>

    </div>

</div>

@endforeach

</div>  </div>
    </section>
@endsection