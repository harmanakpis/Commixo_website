@extends('layouts.app')

@section('content')
<div class="container py-5">

   <h2 class="mb-4 fw-bold">
      {{ $category->name }}
   </h2>

   <div class="row">

      @forelse($providers as $provider)

      <!-- CARD -->
      <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
         <div class="card provider-card border-0 shadow-sm h-100 position-relative">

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

               <!-- Buttons -->
               <div class="d-grid gap-2 mt-2">

                  <!-- View Profile -->
                  <a href="{{ route('providers.show',$provider->id) }}" 
                     class="btn btn-outline-dark btn-sm">
                     View Profile
                  </a>

                  @if($provider->plan == 'paid')
                     @if($provider->phone)
                     <a href="tel:{{ $provider->phone }}" 
                        class="btn btn-success btn-sm">
                        📞 Call Now
                     </a>
                     @endif
                  @else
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

      <!-- MODAL (separate but still inside loop) -->
      @if($provider->plan != 'paid')
      <div class="modal fade" id="enquiryModal{{ $provider->id }}" tabindex="-1">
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
      @endif

      @empty

      <div class="text-center py-5 w-100">
         <h5>No providers found 😕</h5>
      </div>

      @endforelse

   </div>
</div>

<!-- SCRIPT OUTSIDE LOOP -->
<script>
document.querySelectorAll('input[name="booking_date"]').forEach(function(dateInput) {
    dateInput.addEventListener('change', function () {
        let timeInput = this.closest('form').querySelector('input[name="booking_time"]');

        let selectedDate = this.value;
        let today = new Date().toISOString().split('T')[0];

        if (selectedDate === today) {
            let now = new Date();
            let hours = String(now.getHours()).padStart(2, '0');
            let minutes = String(now.getMinutes()).padStart(2, '0');
            timeInput.min = hours + ':' + minutes;
        } else {
            timeInput.removeAttribute('min');
        }
    });
});
</script>

@endsection