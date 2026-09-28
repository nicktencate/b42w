<header data-bs-theme="dark">
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><img src="{{ asset('images/header_logo.png') }}" alt="Beheer42" /></a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse"
                aria-controls="navbarCollapse"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('last_minute_hosting') }}">"Gisteren" Hosting</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('managed_hosting') }}">Managed Hosting</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('opensource_hosting') }}">Open Source Hosting</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('monitoring') }}">Monitoring</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about_us') }}">Wie Zijn We</a></li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-md-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('status') }}">Network Status</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
