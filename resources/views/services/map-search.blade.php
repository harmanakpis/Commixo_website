@extends('layouts.app')

@section('content')

<div class="container-fluid py-3">

    <div class="row">

        <!-- 📋 LEFT: PROVIDERS LIST -->
        <div class="col-md-4" style="max-height: 90vh; overflow-y: auto;">

            <h5 class="mb-3">Nearby Providers</h5>

            @foreach($providers as $p)
            <div class="card mb-2 provider-item" data-lat="{{ $p->latitude }}" data-lng="{{ $p->longitude }}">
                <div class="card-body">
                    <h6>{{ $p->name }}</h6>
                    <small>{{ $p->city }}</small><br>

                    @if(isset($p->distance))
                        <span class="badge bg-success">{{ round($p->distance,1) }} km</span>
                    @endif

                    <div class="mt-2">
                        <a href="{{ route('providers.show',$p->id) }}" class="btn btn-sm btn-dark">View</a>
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        <!-- 🗺️ RIGHT: MAP -->
        <div class="col-md-8">
            <div id="map" style="height: 85vh; border-radius:10px;"></div>
        </div>

    </div>

</div>

@endsection

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    let map = L.map('map').setView([43.6532, -79.3832], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    let providers = @json($providers);
    let markers = [];

    // 📍 ADD PROVIDERS
    providers.forEach(p => {

        if(p.latitude && p.longitude){

            let marker = L.marker([p.latitude, p.longitude]).addTo(map);

            marker.bindPopup(`
                <strong>${p.name}</strong><br>
                ${p.city ?? ''}<br>
                <a href="/providers/${p.id}">View</a>
            `);

            markers.push(marker);
        }
    });

    // 📍 USER LOCATION
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(pos){

            let userLat = pos.coords.latitude;
            let userLng = pos.coords.longitude;

            let userMarker = L.marker([userLat, userLng], {
                icon: L.icon({
                    iconUrl: 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                    iconSize: [30,30]
                })
            }).addTo(map).bindPopup("You are here");

            markers.push(userMarker);

            // fit bounds
            let group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds());

        });
    }

    // 🖱️ CLICK CARD → MAP FOCUS
    document.querySelectorAll('.provider-item').forEach(card => {

        card.addEventListener('click', function(){

            let lat = this.dataset.lat;
            let lng = this.dataset.lng;

            map.setView([lat, lng], 14);
        });

    });

});
</script>