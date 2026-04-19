<nav class="navbar navbar-expand-lg">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
           <img src="{{ asset('uploads/settings/'.\App\Models\Setting::get('logo')) }}" alt="Commixo"
           class="img-fluid">
          <!-- Logo SVG recreation based on uploaded PDF -->
          <!-- <svg
            width="140"
            height="44"
            viewBox="0 0 320 100"
            xmlns="http://www.w3.org/2000/svg"
          > -->
            <!-- Infinity + People icon -->
            <g transform="translate(10, 5)">
              <!-- copper left figure -->
              <circle cx="22" cy="16" r="6" fill="#C17A3A" />
              <path d="M12,38 Q22,28 32,38" fill="#C17A3A" />
              <!-- green right figure -->
              <circle cx="58" cy="14" r="6" fill="#1B5E20" />
              <path d="M48,36 Q58,26 68,36" fill="#1B5E20" />
              <!-- center copper figure raised arms -->
              <circle cx="40" cy="10" r="6" fill="#C17A3A" />
              <path d="M28,24 Q40,14 52,24" fill="#C17A3A" />
              <!-- Infinity base -->
              <path
                d="M10,52 Q0,42 10,36 Q20,30 30,42 Q40,52 50,42 Q60,30 70,36 Q80,42 70,52 Q60,62 50,52 Q40,42 30,52 Q20,62 10,52Z"
                fill="none"
                stroke="#1B5E20"
                stroke-width="5"
              />
              <path
                d="M10,48 Q20,56 30,48 Q40,40 50,48 Q60,56 70,48"
                fill="none"
                stroke="#C17A3A"
                stroke-width="3"
                opacity="0.7"
              />
            </g>
            <!-- COMMIXO text -->
            <!-- <text
              x="93"
              y="68"
              font-family="'Playfair Display', serif"
              font-size="36"
              font-weight="700"
              fill="#1B5E20"
              letter-spacing="3"
            >
              COMMIXO
            </text> -->
          </svg>
        </a>

        <button
          class="navbar-toggler border-0"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navMenu"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
          <ul class="navbar-nav mx-auto gap-1">
            <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{  url('/page/about-us') }}">About Us</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ url('/page/categories') }}">Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ url('/page/blogs') }}">Blogs</a></li>
            <!-- <li class="nav-item"><a class="nav-link" href="{{ url('/page/careers') }}">Careers</a></li> -->
            <li class="nav-item"><a class="nav-link" href="{{ url('/page/contact-us') }}">Contact</a></li>
          </ul>
          <div class="d-flex gap-2 mt-3 mt-lg-0">
            @guest
            <a href="{{ route('jobs.create') }}" class="btn btn-nav-login">Post a Job</a>
            <a href="{{ route('login') }}" class="btn btn-nav-login">Log In</a>
            <!-- <a href="{{ route('register') }}" class="btn btn-nav-login">Sign Up</a> -->
            <a href="{{ route('provider.register') }}" class="btn btn-nav-signup">Become A Provider</a>
            @endguest
            @auth
                @if (auth()->user()->role === 'provider')
                    <a class="btn btn-nav-login" href="{{ route('provider.dashboard') }}">
                        Dashboard
                    </a>
                @endif
                @if (auth()->user()->role === 'admin')
                    <a class="btn btn-nav-login" href="{{ route('admin.dashboard') }}">
                        Admin Dashboard
                    </a>
                @endif
                 @if (auth()->user()->role === 'customer')
                 <a href="{{ route('jobs.create') }}" class="btn btn-nav-login">Post a Job</a>
                  <!-- ✅ Customer Dashboard -->
                <a href="{{ route('customer.dashboard') }}" class="btn btn-nav-login">
                    📊 Dashboard
                </a>
                 @endif
                  <form method="POST" action="{{ route('logout') }}"> @csrf
                     <button class="btn btn-nav-signup">Logout</button>
                  </form>
             @endauth
          </div>
        </div>
      </div>
    </nav>