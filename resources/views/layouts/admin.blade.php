<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .sidebar-nav .nav-link {
    padding: 10px 15px;
    border-radius: 6px;
    transition: 0.2s;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }

        .sidebar-nav .nav-link i {
            font-size: 16px;
        }
</style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
       <div class="col-md-2 admin-sidebar text-white min-vh-100 p-3">

            <h5 class="mb-4 fw-bold">Admin Panel</h5>

            <ul class="nav nav-pills flex-column sidebar-nav">

                <!-- DASHBOARD -->
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.dashboard') }}"
                    class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-secondary' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>
                        Dashboard
                    </a>
                </li>


                <!-- MANAGEMENT TITLE -->
                <li class="nav-item mt-3 text-uppercase text-light  small px-3">
                    Management
                </li>


                <!-- Categories -->
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.categories.index') }}"
                    class="nav-link text-white {{ request()->routeIs('admin.categories.*') ? 'active bg-secondary' : '' }}">
                        <i class="bi bi-diagram-3 me-2"></i>
                        Categories
                    </a>
                </li>


                <!-- Providers -->
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.providers.index') }}"
                    class="nav-link text-white {{ request()->routeIs('admin.providers.*') ? 'active bg-secondary' : '' }}">
                        <i class="bi bi-person-badge me-2"></i>
                        Providers
                    </a>
                </li>


                <!-- BOOKINGS -->
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.bookings.index') }}"
                    class="nav-link text-white {{ request()->routeIs('admin.bookings.*') ? 'active bg-secondary' : '' }}">
                        <i class="bi bi-calendar-check me-2"></i>
                        Bookings
                    </a>
                </li>


                <!-- DOCUMENTS APPROVAL -->
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.documents.index') }}"
                    class="nav-link text-white {{ request()->routeIs('admin.documents.*') ? 'active bg-secondary' : '' }}">
                        <i class="bi bi-shield-check me-2"></i>
                        Documents Approval
                    </a>
                </li>


                <!-- SETTINGS TITLE -->
                <li class="nav-item mt-4 text-uppercase  small px-3">
                    Account
                </li>


                <!-- LOGOUT -->
                <li class="nav-item mt-2 px-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-danger btn-sm w-100">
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
                Admin Panel
            </span>

            <!-- Right -->
            <div class="d-flex align-items-center">

                <input type="text"
                       class="form-control me-3"
                       placeholder="Search..."
                       style="width:200px;">

                <button class="btn btn-light me-3 position-relative">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                    </span>
                </button>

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

    <!-- Content Area -->
    <div class="p-4">
        @yield('content')
    </div>

</div>
    </div>
</div>

</body>
</html>