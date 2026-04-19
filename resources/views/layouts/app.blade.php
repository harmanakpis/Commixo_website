<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Commixo') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    </head>
   <body>
    @include('layouts.navigation')
    <main class="">
            {{ $slot ?? '' }}
            @yield('content')
        
    </main>
 <footer class="footer">
  <div class="container">
    <div class="row g-5">

      <!-- LEFT: BRAND (Same as before) -->
      <div class="col-lg-4">
        <div class="footer-brand">

          <!-- Logo -->
          <svg width="140" height="44" viewBox="0 0 320 100">
            <g transform="translate(10, 5)">
              <circle cx="22" cy="16" r="6" fill="#C17A3A" />
              <path d="M12,38 Q22,28 32,38" fill="#C17A3A" />
              <circle cx="58" cy="14" r="6" fill="#81C784" />
              <path d="M48,36 Q58,26 68,36" fill="#81C784" />
              <circle cx="40" cy="10" r="6" fill="#C17A3A" />
              <path d="M28,24 Q40,14 52,24" fill="#C17A3A" />
              <path d="M10,52 Q0,42 10,36 Q20,30 30,42 Q40,52 50,42 Q60,30 70,36 Q80,42 70,52 Q60,62 50,52 Q40,42 30,52 Q20,62 10,52Z"
                fill="none" stroke="#81C784" stroke-width="5"/>
            </g>
            <text x="93" y="68" font-size="36" font-weight="700" fill="#FFFFFF">
              COMMIXO
            </text>
          </svg>

          <p class="mt-2">
            @if(\App\Models\Setting::get('hero_subtitle'))
              {{ \App\Models\Setting::get('hero_subtitle') }}
            @endif
          </p>

          <!-- Social -->
          <div class="social-links mt-3">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
      </div>

      <!-- RIGHT: MODERN LINKS -->
      <div class="col-lg-8">
        <h6 class="mb-3">Quick Links</h6>

        <div class="footer-pill-links d-flex flex-wrap gap-2">
          <a href="/page/about-us" class="pill">About Us</a>
          <a href="/page/privacy-policy" class="pill">Privacy Policy</a>
          <a href="/page/terms-and-conditions" class="pill">Terms & Conditions</a>
          <a href="/page/disclaimer" class="pill">Disclaimer</a>
          <a href="/page/guidelines" class="pill">Community Guidelines</a>
          <a href="/page/cookie-policy" class="pill">Cookie Policy</a>
          <a href="/page/contact-us" class="pill">Contact Us</a>
          <!-- <a href="/page/careers" class="pill">Careers</a> -->
          <a href="provider/register" class="pill">Join as a Professional</a>
        </div>
      </div>

    </div>

    <!-- BOTTOM (Same as before) -->
    <div class="footer-bottom mt-4">
      <div class="row align-items-center">
        
        <div class="col-md-6">
          © 2026 Commixo. All rights reserved.
        </div>

        <div class="col-md-6 text-md-end mt-2 mt-md-0">
          <div class="contact-info d-flex align-items-center justify-content-md-end gap-3 flex-wrap">

            <span>
              <i class="fas fa-map-marker-alt me-1" style="color: var(--purple-light)"></i>
              Brumpton, Canada
            </span>

            <span>
              <i class="fas fa-envelope me-1" style="color: var(--purple-light)"></i>
              @if(\App\Models\Setting::get('email'))
                {{ \App\Models\Setting::get('email') }}
              @endif
            </span>

          </div>
        </div>

      </div>
    </div>

  </div>
</footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    
</body>
</html>
