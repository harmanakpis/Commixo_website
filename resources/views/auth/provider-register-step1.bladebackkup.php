@extends('layouts.app')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg border-0 rounded-4">
                
                <!-- Header -->
                <div class="card-header bg-dark text-white text-center rounded-top-4 py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i> Provider Registration
                    </h4>
                </div>

                <div class="card-body p-4">

                    {{-- Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                  <form method="POST" action="{{ route('provider.register.step1') }}" enctype="multipart/form-data">
                    @csrf

                    <input type="text" name="website" style="display:none">
                    <input type="hidden" name="form_time" value="{{ time() }}">

                    <!-- ================= STEP 1 ================= -->
                    <div id="step1">

                        {{-- PERSONAL --}}
                        <h6 class="fw-bold mb-3 text-primary">👤 Personal Info</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                            </div>
                        </div>

                        <hr>

                       

                        {{-- BUSINESS --}}
                        <h6 class="fw-bold mb-3 text-primary">🏢 Business Details</h6>

                        <div class="mb-3">
                            <input type="text" name="business_name" class="form-control" placeholder="Business Name" required>
                        </div>

                        <div class="mb-3">
                            <input type="text" name="phone" class="form-control" placeholder="Phone">
                        </div>

                        <div class="mb-3">
                            <input type="text" name="postal_code" class="form-control" placeholder="Postal Code">
                        </div>

                        <div class="mb-3">
                            <input type="number" name="experience" class="form-control" placeholder="Experience (years)">
                        </div>

                        {{-- SERVICES --}}
                        
                        <h6 class="fw-bold mb-3 text-primary">🛠 Services</h6>

                        @foreach($services->groupBy('category.name') as $category => $items)
                            <div class="mb-3">
                                <h6 class="fw-bold">{{ $category ?? 'Other' }}</h6>

                                <div class="row">
                                    @foreach($items as $service)
                                        <div class="col-6 col-md-4">
                                            <div class="form-check">
                                                <!-- <input type="checkbox"
                                                    class="form-check-input service-checkbox"
                                                    value="{{ $service->id }}"
                                                    data-price="{{ $service->price }}"
                                                    name="services[]"> -->

                                                    <input type="checkbox"
                                                    class="form-check-input service-checkbox"
                                                    value="{{ $service->id }}"
                                                    data-price="{{ $service->price }}"
                                                    data-category-price="{{ $service->category->default_price ?? 0 }}"
                                                    name="services[]">

                                                <label class="small">{{ $service->name }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        <h5>Total: $<span id="total">0</span>/month</h5>
                        <hr>
                        <div class="mb-3">
                            <label>Profile Photo</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                       

                        <button class="btn btn-primary w-100">Continue →</button>

                    </div>

                    </form>
                  
                </div>
            </div>

        </div>
    </div>
</div>
<script>
let total = 0;

document.querySelectorAll('.service-checkbox').forEach(cb => {

    cb.addEventListener('change', function() {

        let servicePrice = parseFloat(this.dataset.price);
        let categoryPrice = parseFloat(this.dataset.categoryPrice);

        // 🔥 Use service price if exists, else category price
        let finalPrice = servicePrice > 0 ? servicePrice : categoryPrice;

        if (this.checked) {
            total += finalPrice;
        } else {
            total -= finalPrice;
        }

        document.getElementById('total').innerText = total.toFixed(2);
    });

});
</script>
@endsection
