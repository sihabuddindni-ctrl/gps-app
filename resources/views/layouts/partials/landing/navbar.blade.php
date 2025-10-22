<nav class="navbar navbar-expand-lg navbar-landing fixed-top job-navbar" id="navbar">
    <div class="container-fluid custom-container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('assets/images/navix1.png') }}" class="card-logo card-logo-dark" alt="logo dark"
                height="35">
            <img src="{{ asset('assets/images/navix1.png') }}" class="card-logo card-logo-light" alt="logo light"
                height="35">
        </a>
        <button class="navbar-toggler fs-20 text-body py-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="mdi mdi-menu"></i>
        </button>

        <div class="navbar-collapse collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mt-lg-0 mx-auto mt-2" id="navbar-example">
                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#process">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#layanan">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#blog">Blog</a>
                </li>
            </ul>

            <div class="">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-soft-primary"><i
                            class="ri-dashboard-line me-1 align-bottom"></i> Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-soft-primary"><i
                            class="ri-user-3-line me-1 align-bottom"></i> Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary ms-1">Register</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>
