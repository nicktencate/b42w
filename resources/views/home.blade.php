@extends('layouts.web')

@section('title', 'Home')

@section('content')
    <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button
                type="button"
                data-bs-target="#myCarousel"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
                aria-label="Slide 1"
            ></button>
            <button
                type="button"
                data-bs-target="#myCarousel"
                data-bs-slide-to="1"
                aria-label="Slide 2"
            ></button>
            <button
                type="button"
                data-bs-target="#myCarousel"
                data-bs-slide-to="2"
                aria-label="Slide 3"
            ></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <svg
                    aria-hidden="true"
                    class="bd-placeholder-img"
                    height="100%"
                    preserveAspectRatio="xMidYMid slice"
                    width="100%"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-color)"
                    ></rect>
                </svg>
                <div class="container">
                    <div class="carousel-caption text-start">
                        <h1>Jouw data, onze diensten.</h1>
                        <p class="opacity-75">
                            Bij Beheer42 blijf je altijd eigenaar van je eigen data en bepaal je zelf met welke partners je deze deelt.
                        </p>
                        <p>
                            <a class="btn btn-lg btn-primary" href="/data_ownership">Meer weten?</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <svg
                    aria-hidden="true"
                    class="bd-placeholder-img"
                    height="100%"
                    preserveAspectRatio="xMidYMid slice"
                    width="100%"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-color)"
                    ></rect>
                </svg>
                <div class="container">
                    <div class="carousel-caption">
                        <h1>Altijd Online.</h1>
                        <p>
                            In 2025 is de verwachting dat jouw dienst altijd beschikbaar is. Daar zorgen wij voor.
                        </p>
                        <p><a class="btn btn-lg btn-primary" href="/availability">Meer weten over beschikbaarheid?</a></p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <svg
                    aria-hidden="true"
                    class="bd-placeholder-img"
                    height="100%"
                    preserveAspectRatio="xMidYMid slice"
                    width="100%"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-color)"
                    ></rect>
                </svg>
                <div class="container">
                    <div class="carousel-caption text-end">
                        <h1>Ervaring boven alles.</h1>
                        <p>
                            Bij Beheer42 hebben we meer dan 100 jaar ervaring met het hosten van applicaties.
                        </p>
                        <p>
                            <a class="btn btn-lg btn-primary" href="/experience">Wil je weten waarom dit belangrijk is?</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide="prev"
        >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide="next"
        >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- Marketing messaging and featurettes
================================================== -->
    <!-- Wrap the rest of the page in another container to center all the content. -->
    <div class="container marketing">
        <!-- Three columns of text below the carousel -->
        <div class="row">
            <div class="col-lg-4">
                <svg
                    aria-label="Placeholder"
                    class="bd-placeholder-img rounded-circle"
                    height="140"
                    preserveAspectRatio="xMidYMid slice"
                    role="img"
                    width="140"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <title>Placeholder</title>
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-color)"
                    ></rect>
                </svg>
                <h2 class="fw-normal">Managed Hosting</h2>
                <p>
                    Ergens een stuk software gevonden of laten maken maar geen idee hoe je deze veilig beschikbaar maakt op het internet of je intranet? Dit is onze specialisatie.
                </p>
                <p>
                    <a class="btn btn-secondary" href="#">Meer informatie &raquo;</a>
                </p>
            </div>
            <!-- /.col-lg-4 -->
            <div class="col-lg-4">
                <svg
                    aria-label="Placeholder"
                    class="bd-placeholder-img rounded-circle"
                    height="140"
                    preserveAspectRatio="xMidYMid slice"
                    role="img"
                    width="140"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <title>Placeholder</title>
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-color)"
                    ></rect>
                </svg>
                <h2 class="fw-normal">Opensource Hosting</h2>
                <p>
                    Wil je graag je eigen instantie van een open-source project zoals Zammad of Nextcloud? Kijk dan niet verder!
                </p>
                <p>
                    <a class="btn btn-secondary" href="#">Meer informatie &raquo;</a>
                </p>
            </div>
            <!-- /.col-lg-4 -->
            <div class="col-lg-4">
                <svg
                    aria-label="Placeholder"
                    class="bd-placeholder-img rounded-circle"
                    height="140"
                    preserveAspectRatio="xMidYMid slice"
                    role="img"
                    width="140"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <title>Placeholder</title>
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-color)"
                    ></rect>
                </svg>
                <h2 class="fw-normal">Monitoring</h2>
                <p>
                    Een melding krijgen als je website of applicatie het niet meer doet? Kijk hier naar onze mogelijkheden.
                </p>
                <p>
                    <a class="btn btn-secondary" href="#">Meer informatie &raquo;</a>
                </p>
            </div>
            <!-- /.col-lg-4 -->
        </div>
        <!-- /.row -->
        <!-- START THE FEATURETTES -->
        <hr class="featurette-divider" />
        <div class="row featurette">
            <div class="col-md-7">
                <h2 class="featurette-heading fw-normal lh-1">
                    Alle servers in Nederland.
                    <span class="text-body-secondary">Zonder cloud.</span>
                </h2>
                <p class="lead">
                    Wij vinden het belangrijk dat je precies weet waar je aan toe bent en wat er met jouw gegevens gebeurt. Bij onze intake zullen we bespreken wat jou het beste uit komt.
                </p>
            </div>
            <div class="col-md-5">
                <svg
                    aria-label="Placeholder: 500x500"
                    class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto"
                    height="500"
                    preserveAspectRatio="xMidYMid slice"
                    role="img"
                    width="500"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <title>Placeholder</title>
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-bg)"
                    ></rect>
                    <text x="50%" y="50%" fill="var(--bs-secondary-color)" dy=".3em">
                        500x500
                    </text>
                </svg>
            </div>
        </div>
        <hr class="featurette-divider" />
        <div class="row featurette">
            <div class="col-md-7 order-md-2">
                <h2 class="featurette-heading fw-normal lh-1">
                    Compliance
                    <span class="text-body-secondary">NEN7510, BIO, ISO 27001</span>
                </h2>
                <p class="lead">
                    Heeft jouw dienst bepaalde compliance eisen? Geen probleem. Wij zorgen er voor dat we alle documentatie netjes aanleveren.
                </p>
            </div>
            <div class="col-md-5 order-md-1">
                <svg
                    aria-label="Placeholder: 500x500"
                    class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto"
                    height="500"
                    preserveAspectRatio="xMidYMid slice"
                    role="img"
                    width="500"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <title>Placeholder</title>
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-bg)"
                    ></rect>
                    <text x="50%" y="50%" fill="var(--bs-secondary-color)" dy=".3em">
                        500x500
                    </text>
                </svg>
            </div>
        </div>
        <hr class="featurette-divider" />
        <div class="row featurette">
            <div class="col-md-7">
                <h2 class="featurette-heading fw-normal lh-1">
                    Nog vragen?
                    <span class="text-body-secondary">Of gelijk onboarden?</span>
                </h2>
                <p class="lead">
                    Hebben we je interesse gewekt en wil je graag jouw applicatie bij ons laten draaien? Geef ons dan een belletje of stuur een email naar <a href="mailto:info@beheer42.nl">info@beheer42.nl</a>. Voor storingen zijn we 7 dagen per week 24 uur per dag bereikbaar, onze experts streven er naar om alle andere vragen binnen 1 werkdag te beantwoorden.
                </p>
            </div>
            <div class="col-md-5">
                <svg
                    aria-label="Placeholder: 500x500"
                    class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto"
                    height="500"
                    preserveAspectRatio="xMidYMid slice"
                    role="img"
                    width="500"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <title>Placeholder</title>
                    <rect
                        width="100%"
                        height="100%"
                        fill="var(--bs-secondary-bg)"
                    ></rect>
                    <text x="50%" y="50%" fill="var(--bs-secondary-color)" dy=".3em">
                        500x500
                    </text>
                </svg>
            </div>
        </div>
        <hr class="featurette-divider" />
        <!-- /END THE FEATURETTES -->
    </div>
    <!-- /.container -->
@endsection
