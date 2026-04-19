@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row g-4">

        <!-- LEFT SIDE -->
        <div class="col-md-4">

            <div class="card shadow-sm border-0 text-center p-3">

                <img src="{{ $provider->profile_photo ? asset($provider->profile_photo) : 'https://via.placeholder.com/120' }}"
                     class="rounded-circle mb-3 mx-auto"
                     width="120" height="120"
                     style="object-fit: cover;">

                <h4 class="fw-bold">{{ $provider->name }}</h4>

                <p class="text-muted mb-1">
                    📍 {{ $provider->city ?? 'Location not available' }}
                </p>

                <!-- Rating -->
                <div class="text-warning mb-2">
                    <!-- ★★★★☆ <small class="text-muted">(4.5)</small> -->
                </div>

                <!-- Experience -->
                @if($provider->experience)
                    <span class="badge bg-light text-dark mb-2">
                        {{ $provider->experience }} years experience
                    </span>
                @endif

                <!-- Contact Buttons -->
                <div class="d-grid gap-2 mt-3">

                    @if($provider->plan == 'paid')

                        <!-- ✅ PAID PROVIDER -->

                        @if($provider->phone)
                        <a href="tel:{{ $provider->phone }}" class="btn btn-success btn-sm">
                            📞 Call Now
                        </a>
                        @endif

                        @if($provider->whatsapp)
                        <a href="https://wa.me/{{ $provider->whatsapp }}" target="_blank" class="btn btn-success btn-sm">
                            💬 WhatsApp
                        </a>
                        @endif

                    @else

                        <!-- ❌ FREE PROVIDER -->

                        <button class="btn btn-warning btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal">
                            Send Enquiry
                        </button>

                    @endif

                </div>
                <div class="modal fade" id="enquiryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="{{ route('enquiry.send', $provider->id) }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">
                        Contact {{ $provider->name }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="text" name="name" class="form-control mb-2"
                        placeholder="Your Name" required>

                    <input type="email" name="email" class="form-control mb-2"
                        placeholder="Your Email" required>

                    <input type="text" name="phone" class="form-control mb-2"
                        placeholder="Your Phone">

                    <textarea name="message" class="form-control mb-2"
                        placeholder="Describe your requirement..." required></textarea>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning w-100">
                        Send Enquiry
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="col-md-8">

            <!-- About -->
            <div class="card shadow-sm border-0 mb-3 p-3">
                <h5 class="fw-bold">About</h5>
                <p class="text-muted">
                    {{ $provider->short_description ?? 'No description available' }}
                </p>
            </div>

            <!-- Services -->
            <div class="card shadow-sm border-0 mb-3 p-3">
                <h5 class="fw-bold">Services</h5>
                <ul class="mb-0">
                    @foreach($provider->categories as $category)
                        <li>{{ $category->name }}</li>
                    @endforeach
                </ul>
            </div>

            <!-- Pricing -->
            <div class="card shadow-sm border-0 mb-3 p-3">
                <h5 class="fw-bold">Pricing</h5>
                <p class="text-muted">
                    {{ $provider->pricing_type ?? 'Contact for pricing' }}
                </p>
            </div>

            <!-- Availability -->
            <div class="card shadow-sm border-0 mb-3 p-3">
                <h5 class="fw-bold">Availability</h5>
                <p class="text-muted mb-1">
                    <strong>Days:</strong> {{ $provider->available_days ?? 'Not specified' }}
                </p>
                <p class="text-muted">
                    <strong>Hours:</strong> {{ $provider->working_hours ?? 'Not specified' }}
                </p>
            </div>

            <!-- Gallery -->
            @if($provider->galleries->count())
            <div class="card shadow-sm border-0 p-3">
                <h5 class="fw-bold">Gallery</h5>
                <div class="row">
                    @foreach($provider->galleries as $image)
                        <div class="col-4 mb-2">
                            <img src="{{ asset($image->image) }}" class="img-fluid rounded">
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

    </div>

</div>


@endsection