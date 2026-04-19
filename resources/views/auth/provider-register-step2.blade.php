@extends('layouts.app')
@section('content')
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

                  <form method="POST" action="{{ route('provider.register.step2') }}" enctype="multipart/form-data">
                    @csrf


                  <h4>🏢 Complete Profile</h4>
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
                        fetch("{{ route('provider.register.step2') }}", {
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
            
                    // jquery2 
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

                    let serviceTotal = {{ session('service_total', 0) }};
                    let finalTotal = serviceTotal;

                    // 👉 SHOW TOTAL
                    if (!document.getElementById('finalTotal')) {
                        let div = document.createElement('div');
                        div.id = "finalTotal";
                        div.className = "alert alert-info mt-3";
                        document.querySelector('.plan-card').parentElement.appendChild(div);
                    }

                    document.getElementById('finalTotal').innerHTML =
                        `💳 Final Amount: $${finalTotal}`;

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
                    </script>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
