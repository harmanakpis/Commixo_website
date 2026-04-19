<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Provider Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 provider-sidebar text-white min-vh-100 p-3">

            <h5 class="mb-4 fw-bold">
                <!-- <i class="bi bi-briefcase me-2"></i> -->
                Provider Panel
            </h5>

            <ul class="nav nav-pills flex-column">

                <li class="nav-item mb-2">
                    <a href="{{ route('provider.dashboard') }}"
                    class="nav-link text-white {{ request()->routeIs('provider.dashboard') ? 'active bg-dark' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>
                        Dashboard
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <!-- <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse"
                    href="#profileMenu"
                    role="button"
                    aria-expanded="false">
                        <span><i class="bi bi-person me-2"></i> Profile</span>
                        <i class="bi bi-chevron-down"></i>
                    </a> -->

                    <!-- <div class="collapse {{ request()->routeIs('provider.profile.*') || request()->routeIs('provider.gallery.*')|| request()->routeIs('provider.documents') ? 'show' : '' }}"  id="profileMenu">
                        <ul class="nav flex-column ms-3">

                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('provider.profile.edit') ? 'active bg-dark' : '' }}"
                                href="{{ route('provider.profile.edit') }}">
                                Edit Profile
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('provider.gallery.index') ? 'active bg-dark' : '' }}"
                                href="{{ route('provider.gallery.index') }}">
                                Photo Gallery
                                </a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link text-white {{ request()->routeIs('provider.documents') ? 'active bg-dark' : '' }}"
                                href="{{ route('provider.documents') }}">
                               Documents
                                </a>
                            </li>

                        </ul>
                    </div> -->

                <li class="nav-item mb-2">
                    <a href="{{ route('provider.profile.edit') }}"
                    class="nav-link text-white {{ request()->routeIs('provider.profile.edit') ? 'active bg-dark' : '' }}">
                        <i class="bi bi-person me-2"></i>
                       Profile
                    </a>    
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('provider.jobs') }}"
                    class="nav-link text-white">
                        <i class="bi bi-briefcase me-2"></i>
                        Jobs
                    </a>
                </li>

                <li class="nav-item mb-2">
                     <a class="nav-link text-white {{ request()->routeIs('provider.gallery.index') ? 'active bg-dark' : '' }}"
                                href="{{ route('provider.gallery.index') }}">
                                <i class="bi bi-images me-2"></i>
                                Upload Gallery
                                </a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link text-white {{ request()->routeIs('provider.documents') ? 'active bg-dark' : '' }}"
                                href="{{ route('provider.documents') }}"> <i class="bi bi-file-earmark-text me-2"></i>Documents  </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="#"
                    class="nav-link text-white">
                        <i class="bi bi-chat-dots me-2"></i>
                        Messages
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-light btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Logout
                        </button>
                    </form>
                </li>

            </ul>

        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-0">
              <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
                <div class="container-fluid">

                    <!-- Left -->
                    <span class="navbar-brand fw-bold">
                        Provider Panel
                    </span>

                    <!-- Right -->
                    <div class="d-flex align-items-center">
                         <a href="{{ url('/') }}" target="_blank" class="btn btn-primary me-3">
                            <i class="bi bi-box-arrow-up-right me-1"></i>
                            Visit Website
                        </a>   
                        <input type="text"
                            class="form-control me-3"
                            placeholder="Search..."
                            style="width:200px;">

                        <!-- <button class="btn btn-light me-3 position-relative">
                            <i class="bi bi-bell"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                3
                            </span>
                        </button> -->

                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle"
                                    data-bs-toggle="dropdown">
                                {{ auth()->user()->name }}
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#">Profile</a>
                                </li>

                                <li>
                                    <form method="POST"
                                        action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                                class="dropdown-item">
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </nav>
            <div class=" p-4">
            @yield('content')
            </div>
        </div>

    </div>
</div>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</body>
</html>