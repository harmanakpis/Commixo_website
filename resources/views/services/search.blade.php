@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h3 class="mb-4">
        Search Results for "{{ $service }}" in "{{ $location }}"
    </h3>

    @if($providers->count() > 0)

        <div class="row">

            @foreach($providers as $provider)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
         <div class="card provider-card border-0 shadow-sm h-100">
             <!-- Premium Badge -->
            @if($provider->plan == 'paid')
               <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">
                  ⭐ Premium
               </span>
            @endif
            <!-- Profile Image -->
            <div class="text-center mt-3">
               <img 
                  src="{{ $provider->profile_photo ? asset($provider->profile_photo) : 'https://via.placeholder.com/100' }}" 
                  class="rounded-circle border"
                  width="90" height="90"
                  style="object-fit: cover;"
                  >
            </div>
            <div class="card-body text-center">
               <!-- Name -->
               <h5 class="mb-1 fw-semibold">
                  {{ $provider->name }}
               </h5>
               @if(isset($provider->distance))
                  <span class="badge bg-success">
                     {{ round($provider->distance, 1) }} km
                  </span>
               @endif
               <!-- City -->
               <p class="text-muted small mb-1">
                  📍 {{ $provider->city ?? 'Location not set' }}
               </p>
               <!-- Experience -->
               @if($provider->experience)
               <span class="badge bg-light text-dark mb-2">
               {{ $provider->experience }} yrs experience
               </span>
               @endif
               <!-- Rating -->
               <div class="text-warning mb-2">
                  <!-- ★★★★☆ <small class="text-muted">(4.5)</small> -->
               </div>
               <!-- Buttons -->
               <div class="d-grid gap-2">

                  <!-- View Profile -->
                  <a href="{{ route('providers.show',$provider->id) }}" 
                     class="btn btn-outline-dark btn-sm">
                     View Profile
                  </a>

                  @if($provider->plan === 'paid')

                     <!-- ✅ PAID: Direct Call -->
                     @if($provider->phone)
                     <a href="tel:{{ $provider->phone }}" 
                        class="btn btn-success btn-sm">
                           📞 Call Now
                     </a>
                     @endif

                  @else

                     <!-- ❌ FREE: Send Enquiry -->
                     <button class="btn btn-warning btn-sm"
                           data-bs-toggle="modal"
                           data-bs-target="#enquiryModal{{ $provider->id }}">
                           Send Enquiry
                     </button>

                  @endif

               </div>
            </div>
         </div>
      </div>
      <div class="modal fade" id="enquiryModal{{ $provider->id }}">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('enquiry.send', $provider->id) }}">
            @csrf

            <div class="modal-content p-3">

                <h5>Contact {{ $provider->name }}</h5>

                <input type="text" name="name" class="form-control mb-2" placeholder="Your Name" required>

                <input type="email" name="email" class="form-control mb-2" placeholder="Your Email" required>

                <input type="text" name="phone" class="form-control mb-2" placeholder="Your Phone">

                <textarea name="message" class="form-control mb-2" placeholder="Your Requirement"></textarea>

                <button class="btn btn-primary w-100">
                    Send Enquiry
                </button>

            </div>
        </form>
    </div>
</div>
            @endforeach

        </div>

    @else

        <div class="text-center">
            <h5>No providers found 😢</h5>
        </div>

    @endif

</div>

@endsection