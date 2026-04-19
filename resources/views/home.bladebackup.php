@extends('layouts.app')

@section('content')

    <section class="hero-section text-white text-center">
    <div class="container">

        <h1 class="display-4 fw-bold mb-3">
        {{ \App\Models\Setting::get('hero_title') }}

        </h1>

        <p class="lead mb-4">
           @if(\App\Models\Setting::get('hero_subtitle'))
                    {{ \App\Models\Setting::get('hero_subtitle') }}
                    @else
                      Plumber, Electrician, Gardener & more
                    @endif
        </p>

        <form class="row justify-content-center g-2 position-relative" method="GET" action="{{ route('services.search') }}">

            <!-- 🔍 SERVICE SEARCH -->
            <div class="col-md-4 position-relative">
                <input type="text" id="searchInput" 
                    class="form-control form-control-lg" 
                    placeholder="What service do you need?" 
                    name="service" autocomplete="off">

                <div id="suggestionsBox" class="list-group position-absolute w-100"></div>
            </div>

            <!-- 📍 LOCATION SEARCH -->
            <div class="col-md-4 position-relative">
                <input type="text" id="locationInput"
                    class="form-control form-control-lg"
                    placeholder="Enter your location"
                    autocomplete="off">

                <!-- <ul id="locationSuggestions" class="list-group position-absolute w-100"></ul> -->

                <!-- Hidden -->
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                <input type="hidden" name="location" id="locationFinal">
            </div>

            <!-- 🔘 BUTTONS -->
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-warning btn-lg w-100 fw-semibold">
                    Search
                </button>

                <button type="button" id="detectLocation" class="btn btn-light">
                    📍
                </button>
            </div>

        </form>

    </div>
</section>

    <!-- ══════════════ CATEGORIES ══════════════ -->
    <section class="category-section">
      <div class="container">
        <div class="text-center">
          <h2 class="section-title">
            Browse by <span class="gradient-text">Category</span>
          </h2>
          <p class="section-sub">
            Over <span>200 service types</span> available across India
          </p>
        </div>
        <div   class="row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6">
         @foreach($categories as $category)
        <div class="col">
            <a href="{{ route('services.category',$category->slug) }}" class="text-decoration-none" style="color: var(--bs-heading-color)">
                
                <div class="category-card">
                    <div class="cat-icon {{ $category->class }}">
                        <i class="bi {{ $category->icon }}"></i>
                    </div>

                    <h6>{{ $category->name }}</h6>
                </div>

            </a>
        </div>
        @endforeach


        </div>
      </div>
    </section>

    <!-- ══════════════ SERVICE IMAGE SLIDER ══════════════ -->
    <section class="service-slider-section">
      <div class="container">
        <div class="text-center">
          <h2 class="section-title">
            Our <span class="gradient-text">Top Services</span>
          </h2>
          <div class="divider-line center"></div>
        </div>
        <div
          id="serviceCarousel"
          class="carousel slide"
          data-bs-ride="carousel"
        >
          <div class="carousel-indicators">
            <button
              type="button"
              data-bs-target="#serviceCarousel"
              data-bs-slide-to="0"
              class="active"
            ></button>
            <button
              type="button"
              data-bs-target="#serviceCarousel"
              data-bs-slide-to="1"
            ></button>
            <button
              type="button"
              data-bs-target="#serviceCarousel"
              data-bs-slide-to="2"
            ></button>
          </div>
          <div class="carousel-inner rounded-4 overflow-hidden">
            <div class="carousel-item active">
              <div class="row g-3">
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?w=600&q=80"
                      alt="Plumbing"
                    />
                    <div class="service-slide-overlay">
                      <h4>Plumbing Services</h4>
                      <p>Leaks, pipe fitting, bathroom work & more</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=600&q=80"
                      alt="Electrical"
                    />
                    <div class="service-slide-overlay">
                      <h4>Electrical Work</h4>
                      <p>Wiring, panels, fixture installation</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=600&q=80"
                      alt="Painting"
                    />
                    <div class="service-slide-overlay">
                      <h4>Painting & Decor</h4>
                      <p>Interior, exterior & texture painting</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="carousel-item">
              <div class="row g-3">
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=600&q=80"
                      alt="Cleaning"
                    />
                    <div class="service-slide-overlay">
                      <h4>Home Cleaning</h4>
                      <p>Deep clean, sofa wash, carpet cleaning</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80"
                      alt="AC"
                    />
                    <div class="service-slide-overlay">
                      <h4>AC & Appliances</h4>
                      <p>Repair, service & installation</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600&q=80"
                      alt="Interior"
                    />
                    <div class="service-slide-overlay">
                      <h4>Interior Design</h4>
                      <p>Modern living, custom furniture, decor</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="carousel-item">
              <div class="row g-3">
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1503387837-b154d5074bd2?w=600&q=80"
                      alt="Carpentry"
                    />
                    <div class="service-slide-overlay">
                      <h4>Carpentry</h4>
                      <p>Furniture, wardrobes & woodwork</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1453728013993-6d66e9c9123a?w=600&q=80"
                      alt="Photography"
                    />
                    <div class="service-slide-overlay">
                      <h4>Photography</h4>
                      <p>Events, portraits, product shoots</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="service-slide-card">
                    <img
                      src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&q=80"
                      alt="IT"
                    />
                    <div class="service-slide-overlay">
                      <h4>IT Support</h4>
                      <p>Setup, repair & networking</p>
                      <a href="#">Explore Providers →</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#serviceCarousel"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#serviceCarousel"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
    </section>

    <!-- ══════════════ HOW IT WORKS ══════════════ -->
    <section class="how-section">
      <div class="container">
        <div class="text-center">
          <h2 class="section-title">
            How <span class="gradient-text">Commixo</span> Works
          </h2>
          <p class="section-sub">
            Simple steps to connect with the right professional
          </p>
        </div>
        <div class="row g-4 justify-content-center">
          <div class="col-6 col-md-3">
            <div class="step-card">
              <div class="step-num">1</div>
              <h5>Search Service</h5>
              <p>
                Type what you need and your location to find the right experts.
              </p>
              <span class="step-connector d-none d-md-block"
                ><i class="fas fa-chevron-right"></i
              ></span>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="step-card">
              <div class="step-num">2</div>
              <h5>Browse Profiles</h5>
              <p>Compare ratings, reviews, prices, and portfolios easily.</p>
              <span class="step-connector d-none d-md-block"
                ><i class="fas fa-chevron-right"></i
              ></span>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="step-card">
              <div class="step-num">3</div>
              <h5>Book & Confirm</h5>
              <p>Send a request and confirm your appointment in minutes.</p>
              <span class="step-connector d-none d-md-block"
                ><i class="fas fa-chevron-right"></i
              ></span>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="step-card">
              <div class="step-num">4</div>
              <h5>Rate & Review</h5>
              <p>Share your experience to help the community grow stronger.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ══════════════ FEATURED PROVIDERS ══════════════ -->
<section class="providers-section">
  <div class="container">

    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
      <div>
        <h2 class="section-title mb-1">
          Featured <span class="gradient-text">Providers</span>
        </h2>
        <div class="divider-line"></div>
      </div>
    </div>

    <!-- ✅ ONLY THIS -->
    <div class="row g-4" id="provider-list">
        @include('partials.providers')
    </div>

    <div class="text-center mt-4">
        <button id="loadMoreBtn" class="btn btn-warning px-4 py-2">
            Load More
        </button>
    </div>

  </div>
</section>

    <!-- ══════════════ PROMO BANNER ══════════════ -->
    <section class="promo-section">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7">
            <h2>Are You a Service Professional?<br />Join Commixo Today</h2>
            <p>
              Grow your business by connecting with thousands of customers
              actively looking for your services.
            </p>
            <a href="{{ route('provider.register') }}" class="btn btn-promo">Join as a Provider</a>
            <!-- <a href="#" class="btn btn-promo-outline">Learn More</a> -->
          </div>
          <div class="col-lg-5 d-none d-lg-block text-center mt-4 mt-lg-0">
            <img
              src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=460&q=80"
              alt="Join"
              style="
                border-radius: 18px;
                max-height: 300px;
                object-fit: cover;
                box-shadow: 0 16px 50px rgba(0, 0, 0, 0.35);
              "
            />
          </div>
        </div>
      </div>
    </section>


   <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AlzaSyByq1-8kz2S3ROY2ase1ymS5LSslOleL2c&libraries=places"></script>    -->
   <script 
src="https://maps.googleapis.com/maps/api/js?key=AlzaSyByq1-8kz2S3ROY2ase1ymS5LSslOleL2c&libraries=places" 
async defer>
</script>
<script>

let page = 2;

document.getElementById('loadMoreBtn').addEventListener('click', function () {

    let btn = this;
    btn.innerText = "Loading...";

    fetch(`?page=${page}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(data => {

        if (data.trim() === '') {
            btn.innerText = "No More Providers";
            btn.disabled = true;
            return;
        }

        document.getElementById('provider-list')
            .insertAdjacentHTML('beforeend', data);

        btn.innerText = "Load More";
        page++;
    });
});

//GET USER Location
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function(position) {

        document.getElementById('latitude').value = position.coords.latitude;
        document.getElementById('longitude').value = position.coords.longitude;

    });
}


document.addEventListener("DOMContentLoaded", function () {

 initAutocomplete();

    let searchInput = document.getElementById('searchInput');
    let suggestionsBox = document.getElementById('suggestionsBox');

    let locationInput = document.getElementById('locationInput');
    // let locationBox = document.getElementById('locationSuggestions');

    let latInput = document.getElementById('latitude');
    let lngInput = document.getElementById('longitude');
    let locationFinal = document.getElementById('locationFinal');

    let debounce;

    // 🔍 SERVICE SUGGESTIONS
    searchInput.addEventListener('keyup', function () {

        clearTimeout(debounce);
        let query = this.value;

        if (query.length < 2) {
            suggestionsBox.innerHTML = '';
            return;
        }

        debounce = setTimeout(() => {

            fetch(`/search/suggestions?q=${query}`)
              .then(res => {
                  if (!res.ok) throw new Error("Network error");
                  return res.json();
              })
              .then(data => {

                  suggestionsBox.innerHTML = '';

                  data.forEach(item => {
                      let el = document.createElement('a');
                      el.classList.add('list-group-item', 'list-group-item-action');
                      el.innerText = item.name;

                      el.onclick = () => {
                          searchInput.value = item.name;
                          suggestionsBox.innerHTML = '';
                      };

                      suggestionsBox.appendChild(el);
                  });

              })
              .catch(err => {
                  console.log("Suggestion error:", err);
              });

        }, 300);
    });

    // 📍 LOCATION AUTOCOMPLETE (PHOTON API)
    // locationInput.addEventListener("keyup", function () {

    //     clearTimeout(debounce);
    //     let query = this.value;

    //     if (query.length < 3) {
    //         locationBox.innerHTML = '';
    //         return;
    //     }

    //     debounce = setTimeout(() => {

    //         fetch(`https://photon.komoot.io/api/?q=${query}&limit=5`)
    //             .then(res => res.json())
    //             .then(data => {

    //                 locationBox.innerHTML = '';

    //                 data.features.forEach(place => {

    //                     if (place.properties.country !== "Canada") return;

    //                     let name = place.properties.name || '';
    //                     let city = place.properties.city || place.properties.district || '';
    //                     let state = place.properties.state || '';
    //                     let lat = place.geometry.coordinates[1];
    //                     let lng = place.geometry.coordinates[0];

    //                     let full = `${name}, ${city}, ${state}, Canada`;

    //                     let li = document.createElement("li");
    //                     li.classList.add("list-group-item");
    //                     li.innerText = full;

    //                     li.onclick = () => {
    //                         locationInput.value = full;
    //                         locationFinal.value = full;
    //                         latInput.value = lat;
    //                         lngInput.value = lng;
    //                         locationBox.innerHTML = '';
    //                     };

    //                     locationBox.appendChild(li);
    //                 });

    //             });

    //     }, 300);
    // });




    // 📍 GPS DETECT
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
                    locationInput.value = address;
                    locationFinal.value = address;
                });

        }, function() {
            alert("Unable to fetch location");
        });

    });

});
function initAutocomplete() {

    let input = document.getElementById('locationInput');

    let autocomplete = new google.maps.places.Autocomplete(input, {
        types: ['geocode'],
        componentRestrictions: { country: "ca" } // Canada
    });

    autocomplete.addListener('place_changed', function () {

        let place = autocomplete.getPlace();

        if (!place.geometry) return;

        document.getElementById('latitude').value = place.geometry.location.lat();
        document.getElementById('longitude').value = place.geometry.location.lng();
        document.getElementById('locationFinal').value = place.formatted_address;
    });
}
</script>
@endsection