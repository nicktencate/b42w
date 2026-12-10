<header>
    <link rel="stylesheet" href="{{ asset('fonts/header.css') }}">
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top site-nav">
        <div class="container">
            <a class="navbar-brand" href="/"><span style="font-family: 'Montserrat', sans-serif">Beheer</span><span style="color: #34A8EB; font-family: 'Inter', sans-serif">42</span></a>
            <button class="theme-toggle ms-auto me-2" type="button" hidden>
                Lichte modus
            </button>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse"
                aria-controls="navbarCollapse"
                aria-expanded="false"
                aria-label="Navigatie openen of sluiten"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item"><a class="nav-link {{ Route::current()->getName() == "home" ? 'active' : ''}}" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('managed_hosting') ? 'active' : ''}}" href="{{ route('managed_hosting') }}">Managed Hosting</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('opensource_hosting') ? 'active' : ''}}" href="{{ route('opensource_hosting') }}">Open Source Hosting</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('monitoring') ? 'active' : ''}}" href="{{ route('monitoring') }}">Monitoring</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('about_us') ? 'active' : ''}}" href="{{ route('about_us') }}">Wie Zijn We</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : ''}}" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-md-0">
                    <li class="nav-item"><a class="nav-link {{ request()->is('status') ? 'active' : ''}}" href="{{ route('status') }}">Status</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
