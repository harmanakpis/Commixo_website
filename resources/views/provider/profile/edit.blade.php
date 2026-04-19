@extends('layouts.provider')

@section('content')

<div class="container py-4">

    <div class="card shadow-lg border-0 rounded-4">

        <!-- Header -->
        <div class="card-header bg-dark text-white rounded-top-4 py-3">
            <h5 class="mb-0">
                👤 My Profile
            </h5>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('provider.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                {{-- PERSONAL --}}
                <h6 class="fw-bold text-primary mb-3">👤 Personal Info</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" name="name" class="form-control rounded-3"
                               value="{{ auth()->user()->name }}" placeholder="Full Name">
                    </div>

                    <div class="col-md-6 mb-3">
                        <input type="email" name="email" class="form-control rounded-3"
                               value="{{ auth()->user()->email }}" placeholder="Email">
                    </div>
                </div>

                <hr>

                {{-- BUSINESS --}}
                <h6 class="fw-bold text-primary mb-3">🏢 Business</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="text" name="business_name" class="form-control rounded-3"
                               value="{{ auth()->user()->business_name }}" placeholder="Business Name">
                    </div>

                    <div class="col-md-6 mb-3">
                        <input type="text" name="phone" class="form-control rounded-3"
                               value="{{ auth()->user()->phone }}" placeholder="Phone">
                    </div>

                    <div class="col-md-6 mb-3">
                        <input type="text" name="whatsapp" class="form-control rounded-3"
                               value="{{ auth()->user()->whatsapp }}" placeholder="WhatsApp">
                    </div>

                    <div class="col-md-6 mb-3">
                        <select name="show_phone" class="form-control rounded-3">
                            <option value="1" {{ auth()->user()->show_phone ? 'selected' : '' }}>Show Phone</option>
                            <option value="0" {{ !auth()->user()->show_phone ? 'selected' : '' }}>Hide Phone</option>
                        </select>
                    </div>
                </div>

                <hr>

                {{-- LOCATION --}}
                <h6 class="fw-bold text-primary mb-3">📍 Location</h6>

                <div class="mb-3 position-relative">

                    <div class="input-group">
                        <span class="input-group-text bg-white">🔎</span>

                        <input type="text" id="location" name="address"
                               class="form-control rounded-end"
                               value="{{ auth()->user()->city }}"
                               placeholder="Search your location">

                        <button type="button" id="detectLocation" class="btn btn-outline-dark">
                            📍
                        </button>
                    </div>

                    <ul id="suggestions" class="list-group custom-dropdown"></ul>

                    <input type="hidden" name="latitude" id="lat" value="{{ auth()->user()->latitude }}">
                    <input type="hidden" name="longitude" id="lng" value="{{ auth()->user()->longitude }}">
                </div>

                <!-- Map -->
                <div id="map" style="height: 250px; border-radius: 10px; display:none;"></div>

                <div class="row mt-3">
                    <div class="col-md-6 mb-3">
                        <input type="text" name="city" class="form-control rounded-3"
                               value="{{ auth()->user()->city }}" placeholder="City">
                    </div>

                     <div class="col-md-6 mb-3">
                        <input type="text" name="state" class="form-control rounded-3"
                            value="{{ auth()->user()->state }}" placeholder="State / Province">
                    </div>
                </div>

                <hr>

                {{-- SERVICE --}}
            {{-- SERVICES --}}
                <h6 class="fw-bold text-primary mb-3">🛠 Services</h6>

                <div class="mb-3">
                    <select name="services[]" class="form-control rounded-3" multiple style="height: 200px;">

                        @foreach($services->groupBy('category.name') as $category => $items)

                            <optgroup label="{{ $category }}">

                                @foreach($items as $service)
                                    <option value="{{ $service->id }}"
                                        {{ $provider->services->contains($service->id) ? 'selected' : '' }}>
                                        
                                        {{ $service->name }} (${{ $service->price }})
                                    </option>
                                @endforeach

                            </optgroup>

                        @endforeach

                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <input type="number" name="experience" class="form-control rounded-3"
                               value="{{ auth()->user()->experience }}" placeholder="Experience">
                    </div>

                    <div class="col-md-6 mb-3">
                        <select name="pricing_type" class="form-control rounded-3">
                            <option value="hourly" {{ auth()->user()->pricing_type=='hourly'?'selected':'' }}>Hourly</option>
                            <option value="fixed" {{ auth()->user()->pricing_type=='fixed'?'selected':'' }}>Fixed</option>
                            <option value="contact" {{ auth()->user()->pricing_type=='contact'?'selected':'' }}>Contact</option>
                        </select>
                    </div>
                </div>

                <hr>

                {{-- ABOUT --}}
                <h6 class="fw-bold text-primary mb-3">📝 About</h6>

                <textarea name="short_description" rows="3"
                          class="form-control rounded-3 mb-3"
                          placeholder="Short Description">{{ auth()->user()->short_description }}</textarea>

                {{-- IMAGE --}}
                <div class="mb-3">
                    <img src="{{ asset(auth()->user()->profile_photo) }}"
                         width="90" class="rounded-circle mb-2">

                    <input type="file" name="profile_photo" class="form-control rounded-3">
                </div>

                <button class="btn btn-dark w-100 py-2 rounded-3">
                    🚀 Update Profile
                </button>

            </form>
        </div>
    </div>
</div>

{{-- LOCATION SCRIPT --}}
<script>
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
                    let city = place.properties.city || '';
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

// 📍 SELECT LOCATION
function selectLocation(address, lat, lng, city, state) {
    input.value = address;
    latInput.value = lat;
    lngInput.value = lng;

    document.querySelector("input[name='city']").value = city;
    document.querySelector("select[name='province']").value = state;

    suggestionBox.innerHTML = "";

    showMap(lat, lng);
}

// 🗺️ SHOW MAP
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

// 📍 CURRENT LOCATION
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

        // Reverse geocoding
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {

                let address = data.display_name;

                input.value = address;

                // Try to fill city/province
                let addr = data.address || {};
                document.querySelector("input[name='city']").value = addr.city || addr.town || '';
                document.querySelector("select[name='province']").value = addr.state || '';

                showMap(lat, lng);
            });

    }, function() {
        alert("Unable to fetch location");
    });

});
</script>
@endsection