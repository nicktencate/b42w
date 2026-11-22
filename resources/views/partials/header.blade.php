<header data-bs-theme="dark">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter&amp;family=Montserrat&amp;display=swap">
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><span style="font-family: 'Montserrat', sans-serif">Beheer</span><span style="color: #34A8EB; font-family: 'Inter', sans-serif">42</span></a>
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
                        <a class="nav-link active" aria-current="page" href="/">Home</a>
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
