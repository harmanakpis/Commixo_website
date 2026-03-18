<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
            ServiceHub
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-center">

                @guest

                <li class="nav-item me-2">

                    <a href="{{ route('login') }}" class="btn btn-outline-primary px-4">
                        Login
                    </a>

                </li>

                <li class="nav-item">

                    <a href="{{ route('register') }}" class="btn btn-success px-4">
                        Become a Provider
                    </a>

                </li>

                @endguest


                @auth

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle fw-semibold" data-bs-toggle="dropdown">

                        {{ auth()->user()->name }}

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a class="dropdown-item" href="{{ route('provider.dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button class="dropdown-item">
                                    Logout
                                </button>

                            </form>

                        </li>

                    </ul>

                </li>

                @endauth

            </ul>

        </div>

    </div>
</nav>