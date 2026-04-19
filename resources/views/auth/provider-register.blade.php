@extends('layouts.app')

@section('content')
<style>
    .service-card {
    cursor: pointer;
}

.service-box {
    transition: 0.3s ease;
    border: 2px solid #eee;
}

.service-card input:checked + .service-box {
    border-color: #0d6efd;
    background: #eef4ff;
    transform: scale(1.03);
}

.service-box:hover {
    border-color: #0d6efd;
}
    </style>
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

                  <form method="POST" action="{{ route('provider.register') }}" enctype="multipart/form-data">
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

                        {{-- LOCATION --}}
                        <h6 class="fw-bold mb-3 text-primary">📍 Location</h6>

                        <div class="mb-3">
                            <input type="text" id="location" name="location" class="form-control" placeholder="Search location" required>
                            <ul id="suggestions" class="list-group"></ul>

                            <input type="hidden" name="latitude" id="lat">
                            <input type="hidden" name="longitude" id="lng">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <select name="province" class="form-control" required>
                                    <option value="">Select Province</option>
                                    <option>Ontario</option>
                                    <option>British Columbia</option>
                                    <option>Alberta</option>
                                    <option>Quebec</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input type="text" name="city" class="form-control" placeholder="City">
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

                        <div class="mb-3">
                            <textarea name="about" class="form-control" placeholder="About your service" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Profile Photo</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <hr>

                        {{-- PROFESSIONAL --}}
                        <h6 class="fw-bold mb-3 text-success">📋 Professional Details</h6>

                        <div class="mb-3">
                            <input type="text" name="website_name" class="form-control" placeholder="Website">
                        </div>

                        <div class="mb-3">
                            <select name="licensed" class="form-control">
                                <option value="na">Licensed?</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <select name="red_seal" class="form-control">
                                <option value="na">Red Seal?</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <button type="button" class="btn btn-primary w-100" onclick="goToStep2()">
                            Continue →
                        </button>

                    </div>


                    <!-- ================= STEP 2 ================= -->
                    <div id="step2" style="display:none;">

                        {{-- SERVICES --}}
                        <h6 class="fw-bold mb-3 text-primary">🛠 Services</h6>

                        @foreach($services->groupBy('category.name') as $category => $items)
                            <div class="mb-3">
                                <h6 class="fw-bold">{{ $category ?? 'Other' }}</h6>

                                <div class="row">
                                    @foreach($items as $service)
                                        <div class="col-6 col-md-4">
                                            <div class="form-check">
                                                <input type="checkbox"
                                                    class="form-check-input service-checkbox"
                                                    value="{{ $service->id }}"
                                                    data-price="{{ $service->price }}"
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

                        {{-- PLAN --}}
                        <input type="hidden" name="plan" id="plan" value="free">

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card p-3 text-center plan-card border-primary"
                                    onclick="selectPlan('free', this)">
                                    🆓 Free Plan
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card p-3 text-center plan-card"
                                    onclick="selectPlan('paid', this)">
                                    💎 Premium Plan
                                </div>
                            </div>
                        </div>

                        {{-- PREMIUM --}}
                        <div id="premiumFields" style="display:none;">
                            <textarea name="why_choose_us" class="form-control mb-2" placeholder="Why choose you?"></textarea>
                            <textarea name="our_story" class="form-control mb-2" placeholder="Your story"></textarea>
                            <input type="text" name="instagram" class="form-control mb-2" placeholder="Instagram">
                            <input type="text" name="facebook" class="form-control mb-2" placeholder="Facebook">
                            <input type="text" name="youtube" class="form-control mb-2" placeholder="YouTube">
                            <textarea name="price_list" class="form-control mb-2" placeholder="Price list"></textarea>
                        </div>

                        <button type="submit" id="registerBtn" class="btn btn-dark w-100">
                            🚀 Register
                        </button>

                        <button type="button" id="payBtn" class="btn btn-warning w-100 d-none">
                            💳 Pay & Register
                        </button>

                    </div>

                    </form>
                    <script src="https://js.stripe.com/v3/"></script>
                    <script>
            document.getElementById('payBtn').addEventListener('click', function () {

                let form = document.querySelector('form');
                let formData = new FormData(form);

                // Disable button (avoid double click)
                this.innerHTML = "⏳ Redirecting to payment...";
                this.disabled = true;

                // STEP 1: CREATE USER
                fetch("{{ route('provider.register') }}", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.json())
                .then(data => {

                    if (!data.user_id) {
                        alert("Error creating user");
                        return;
                    }

                    // STEP 2: CREATE STRIPE SESSION
                    return fetch("{{ route('stripe.session') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            user_id: data.user_id
                        })
                    });

                })
                .then(res => res.json())
                .then(session => {

                    var stripe = Stripe("{{ env('STRIPE_KEY') }}");

                    return stripe.redirectToCheckout({
                        sessionId: session.id
                    });

                })
                .catch(err => {
                    console.error(err);
                    alert("Something went wrong");
                });
            });
            </script>
            <script>
            // let total = 0;

            // document.querySelectorAll('.service-checkbox').forEach(cb => {
            //     cb.addEventListener('change', function() {
            //         let price = parseFloat(this.dataset.price);

            //         if (this.checked) total += price;
            //         else total -= price;

            //         document.getElementById('total').innerText = total;
            //     });
            // });
            </script>
                    <script>
                    document.addEventListener("DOMContentLoaded", function () {

                        let input = document.getElementById("location");
                        let suggestionBox = document.getElementById("suggestions");
                        let latInput = document.getElementById("lat");
                        let lngInput = document.getElementById("lng");
                        let mapDiv = document.getElementById("map");

                        let map, marker;
                        let debounceTimer;

                        // 🔎 AUTOCOMPLETE
                        input.addEventListener("keyup", function () {
                            clearTimeout(debounceTimer);
                            let query = this.value;

                            if (query.length < 3) {
                                suggestionBox.innerHTML = "";
                                return;
                            }

                            debounceTimer = setTimeout(() => {
                                fetch(`https://photon.komoot.io/api/?q=${query}&limit=5`)
                                    .then(res => res.json())
                                    .then(data => {
                                        suggestionBox.innerHTML = "";

                                        data.features.forEach(place => {

                                            if (place.properties.country !== "Canada") return;

                                            let name = place.properties.name || '';
                                            let city = place.properties.city || place.properties.district || '';
                                            let state = place.properties.state || '';
                                            let lat = place.geometry.coordinates[1];
                                            let lng = place.geometry.coordinates[0];

                                            let full = `${name}, ${city}, ${state}, Canada`;

                                            let li = document.createElement("li");
                                            li.classList.add("list-group-item");
                                            li.innerHTML = `📍 ${full}`;

                                            li.onclick = () => selectLocation(full, lat, lng, city, state);

                                            suggestionBox.appendChild(li);
                                        });
                                    });
                            }, 300);
                        });

                        function selectLocation(address, lat, lng, city, state) {
                            input.value = address;
                            latInput.value = lat;
                            lngInput.value = lng;

                            document.querySelector("input[name='city']").value = city;
                            document.querySelector("select[name='province']").value = state;

                            suggestionBox.innerHTML = "";
                            showMap(lat, lng);
                        }

                        function showMap(lat, lng) {
                            mapDiv.style.display = "block";

                            if (!map) {
                                map = L.map('map').setView([lat, lng], 13);

                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '© OpenStreetMap'
                                }).addTo(map);

                                marker = L.marker([lat, lng]).addTo(map);
                            } else {
                                map.setView([lat, lng], 13);
                                marker.setLatLng([lat, lng]);
                            }
                        }

                        document.getElementById("detectLocation").addEventListener("click", function () {

                            if (!navigator.geolocation) {
                                alert("Geolocation not supported");
                                return;
                            }

                            navigator.geolocation.getCurrentPosition(function(position) {

                                let lat = position.coords.latitude;
                                let lng = position.coords.longitude;

                                latInput.value = lat;
                                lngInput.value = lng;

                                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                                    .then(res => res.json())
                                    .then(data => {

                                        let address = data.display_name;
                                        input.value = address;

                                        let addr = data.address || {};
                                        let city = addr.city || addr.town || addr.village || addr.suburb || '';
                                        let state = addr.state || '';

                                        document.querySelector("input[name='city']").value = city;
                                        document.querySelector("select[name='province']").value = state;

                                        showMap(lat, lng);
                                    });

                            }, function() {
                                alert("Unable to fetch location");
                            });

                        });

                    });
                    // SELECT PLAN
                   function selectPlan(plan, el) {
                    document.getElementById('plan').value = plan;

                    document.querySelectorAll('.plan-card').forEach(card => {
                        card.classList.remove('border-primary');
                    });

                    el.classList.add('border-primary');

                    if (plan === 'paid') {
                        document.getElementById('premiumFields').style.display = 'block';

                        // 🔥 BUTTON SWITCH
                        document.getElementById('registerBtn').classList.add('d-none');
                        document.getElementById('payBtn').classList.remove('d-none');

                    } else {
                        document.getElementById('premiumFields').style.display = 'none';

                        document.getElementById('registerBtn').classList.remove('d-none');
                        document.getElementById('payBtn').classList.add('d-none');
                    }
                }
                  
                    function goToStep2() {
                        document.getElementById('step1').style.display = 'none';
                        document.getElementById('step2').style.display = 'block';
                        window.scrollTo(0,0);
                    }

                    function selectPlan(plan, el) {
                        document.getElementById('plan').value = plan;

                        document.querySelectorAll('.plan-card').forEach(c => c.classList.remove('border-primary'));
                        el.classList.add('border-primary');

                        if (plan === 'paid') {
                            document.getElementById('premiumFields').style.display = 'block';
                            document.getElementById('registerBtn').classList.add('d-none');
                            document.getElementById('payBtn').classList.remove('d-none');
                        } else {
                            document.getElementById('premiumFields').style.display = 'none';
                            document.getElementById('registerBtn').classList.remove('d-none');
                            document.getElementById('payBtn').classList.add('d-none');
                        }
                    }

                    // price calc
                    let total = 0;
                    document.querySelectorAll('.service-checkbox').forEach(cb => {
                        cb.addEventListener('change', function() {
                            let price = parseFloat(this.dataset.price);
                            this.checked ? total += price : total -= price;
                            document.getElementById('total').innerText = total;
                        });
                    });
                    </script>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
