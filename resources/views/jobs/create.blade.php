@extends('layouts.app')

@section('content')

<div class="container">
    <div class="col-md-6 mx-auto" style="padding: 56px 0px;">
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
        <form method="POST" action="{{ route('jobs.store') }}" class="card p-4 shadow-sm">
            @csrf

            <h4 class="mb-3">📢 Post Your Requirement</h4>

            <!-- Service -->
            <select name="service_id" class="form-control mb-2" required>
                <option value="">Select Service</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">
                        {{ $service->name }}
                    </option>
                @endforeach
            </select>

            <!-- Location -->
            <input type="text" id="location" name="location" class="form-control mb-2" placeholder="Enter location">

            <ul id="suggestions" class="list-group mb-2"></ul>

            <input type="hidden" name="lat" id="lat">
            <input type="hidden" name="lng" id="lng">

            <input type="hidden" name="city">
            <input type="hidden" name="state">

            <!-- Budget -->
            <input type="number" name="budget" class="form-control mb-2" placeholder="Budget (optional)">

            <!-- Description -->
            <textarea name="description" class="form-control mb-3"
                placeholder="Describe your requirement" required></textarea>

            <button class="btn btn-dark w-100">
                🚀 Post Job
            </button>

        </form>

    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    let input = document.getElementById("location");
    let suggestionBox = document.getElementById("suggestions");
    let latInput = document.getElementById("lat");
    let lngInput = document.getElementById("lng");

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

                        let name = place.properties.name || '';
                        let city =
                                place.properties.city ||
                                    place.properties.town ||
                                    place.properties.village ||
                                    place.properties.county ||
                                    place.properties.district ||
                                    place.properties.state || '';
                        let state = place.properties.state || '';
                        let country = place.properties.country || '';

                        let lat = place.geometry.coordinates[1];
                        let lng = place.geometry.coordinates[0];

                        // 👉 India filter (change if needed)
                        if (country !== "Canada") return;

                        let full = `${name}, ${city}, ${state}, ${country}`;

                        let li = document.createElement("li");
                        li.classList.add("list-group-item");
                        li.style.cursor = "pointer";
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

        // ✅ fallback if city still empty
        if (!city) {
            city = state;
        }

        document.querySelector("input[name='city']").value = city;
        document.querySelector("input[name='state']").value = state;

        suggestionBox.innerHTML = "";
    }

});
</script>
@endsection