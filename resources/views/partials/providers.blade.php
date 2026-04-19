@foreach($providers as $provider)
<div class="col-sm-6 col-lg-3">

    <div class="provider-card">

        <!-- IMAGE -->
        <img class="provider-img"
             src="{{ $provider->profile_photo ? asset($provider->profile_photo) : 'https://via.placeholder.com/400x250' }}">

        <div class="provider-body">

            <!-- CATEGORY -->
            <!-- <span class="provider-tag">
                {{ $provider->categories->first()->name ?? 'Service' }}
            </span> -->
                
            <!-- NAME -->
            <h5>
                   <!-- View Profile -->
                  <a href="{{ route('providers.show',$provider->id) }}" 
                    style="text-decoration:none;color:#000">
                      {{ $provider->business_name ?? $provider->name }}
                  </a>
              
                  @if($provider->is_paid)
                    <span class="badge bg-warning">  ⭐ Premium</span>
                    @endif
            </h5>

            <!-- LOCATION -->
            <div class="loc">
                <i class="fas fa-map-marker-alt"></i>
                {{ $provider->city ?? 'India' }}
            </div>
        <div class="provider-footer">
            <span class="badge-verified"
            ><i class="fas fa-check-circle me-1"></i>Verified</span
            >
      
            <!-- <a href="#" class="btn btn-hire">Send Enquiry</a> -->
               @if($provider->plan == 'paid')

                     <!-- ✅ PAID → DIRECT CALL -->
                     @if($provider->phone)
                     <a href="tel:{{ $provider->phone }}" 
                        class="btn btn-hire btn-sm">
                           📞 Call Now
                     </a>

                     <a href="https://wa.me/91{{ $provider->phone }}?text=Hi {{ $provider->business_name ?? $provider->name }}, I found you on our website and want to enquire about your services."
                    target="_blank"
                    class="btn btn-success btn-sm px-2">
                    <i class="fab fa-whatsapp"></i>
                    </a>
                     @endif

                  @else

                     <!-- ❌ FREE → SEND ENQUIRY -->
                     <button class="btn btn-hire btn-sm"
                           data-bs-toggle="modal"
                           data-bs-target="#enquiryModal{{ $provider->id }}">
                           Send Enquiry
                     </button>

                  @endif
        </div>
        </div>
    </div>
</div>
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
@endforeach