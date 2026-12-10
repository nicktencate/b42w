@extends('layouts.web')

@section('title', 'Home')

@section('content')
    <div class="container home-page">
        <section class="home-hero" aria-labelledby="home-title">
            <div class="home-hero-content">
                <p class="section-eyebrow home-badge">Hosting met aandacht</p>
                <h1 id="home-title">De techniek geregeld.<br><span>Ruimte voor jouw ambities.</span></h1>
                <p class="home-hero-description">Met persoonlijk beheer en inzicht in je applicaties blijf jij eigenaar van je gegevens en bepaal je zelf met wie je die deelt.</p>
                <div class="home-actions">
                    <a class="home-button home-button-primary" href="{{ route('contact') }}">Maak kennis <span aria-hidden="true">↗</span></a>
                    <a class="home-button home-button-secondary" href="#diensten">Bekijk onze diensten <span aria-hidden="true">↓</span></a>
                </div>
            </div>
            <div class="home-dashboard" aria-label="Onze aanpak">
                <div class="home-dashboard-header">
                    <span><span class="home-dashboard-dots" aria-hidden="true">● ● ●</span> beheer42 / overzicht</span>
                    <span class="home-dashboard-label">Onze aanpak</span>
                </div>
                <div class="home-dashboard-item"><span>01 / Hosting</span><strong>Beheer dat bij je past</strong></div>
                <div class="home-dashboard-item"><span>02 / Data</span><strong>Jij houdt de regie</strong></div>
                <div class="home-dashboard-item"><span>03 / Monitoring</span><strong>Inzicht in je applicaties</strong></div>
                <div class="home-dashboard-footer"><span aria-hidden="true">&gt;_</span> De techniek geregeld, samen met jou.</div>
            </div>
            <ul class="home-highlights" aria-label="Onze voordelen">
                <li>
                    <svg class="home-highlight-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>
                    <div><strong>Jouw data</strong><span>Jij houdt de regie</span></div>
                </li>
                <li>
                    <svg class="home-highlight-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <div><strong>Altijd online</strong><span>Wij staan voor je klaar</span></div>
                </li>
                <li>
                    <svg class="home-highlight-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="5"/><path d="m8.5 12-1 9L12 18l4.5 3-1-9"/></svg>
                    <div><strong>100+ jaar</strong><span>Gezamenlijke ervaring</span></div>
                </li>
            </ul>
        </section>
        <div class="home-content">
            <section id="diensten" class="home-services" aria-labelledby="services-title">
                <div class="home-section-heading">
                    <div>
                        <p class="section-eyebrow">Onze diensten</p>
                        <h2 id="services-title">Techniek die voor je werkt.</h2>
                    </div>
                    <p>Van dagelijks beheer tot inzicht in je applicaties: wij denken met je mee, op elk niveau.</p>
                </div>
                <div class="home-service-grid">
                    <a class="home-service" href="{{ route('managed_hosting') }}">
                        <div class="home-service-top"><img src="{{ asset('images/circle_managed_hosting.png') }}" alt="" width="72" height="72"><span>01</span></div>
                        <h3>Managed Hosting</h3>
                        <p>Eigen hardware of software, maar geen team voor het beheer? Wij nemen die zorg graag uit handen.</p>
                        <span class="home-service-link">Ontdek managed hosting <span aria-hidden="true">↗</span></span>
                    </a>
                    <a class="home-service" href="{{ route('opensource_hosting') }}">
                        <div class="home-service-top"><img src="{{ asset('images/circle_opensource.png') }}" alt="" width="72" height="72"><span>02</span></div>
                        <h3>Opensource Hosting</h3>
                        <p>Je eigen instantie van een open-sourceproject zoals Zammad of Nextcloud, zonder de zorgen van het beheer.</p>
                        <span class="home-service-link">Ontdek opensource hosting <span aria-hidden="true">↗</span></span>
                    </a>
                    <a class="home-service" href="{{ route('monitoring') }}">
                        <div class="home-service-top"><img src="{{ asset('images/circle_monitoring.png') }}" alt="" width="72" height="72"><span>03</span></div>
                        <h3>Maatwerk Monitoring</h3>
                        <p>Blijf op de hoogte met uitgebreide meldingen als je website of applicatie niet meer werkt.</p>
                        <span class="home-service-link">Ontdek monitoring <span aria-hidden="true">↗</span></span>
                    </a>
                </div>
            </section>

            <section class="home-values" aria-labelledby="values-title">
                <div class="home-section-heading">
                    <div>
                        <p class="section-eyebrow">Helder geregeld</p>
                        <h2 id="values-title">Vertrouwen begint bij inzicht.</h2>
                    </div>
                    <p>Je wilt weten waar je gegevens staan en waar je aan toe bent. Daar maken we samen duidelijke afspraken over.</p>
                </div>
                <div class="home-value-grid">
                    <article class="home-value">
                        <img src="{{ asset('images/square_datacenter.png') }}" alt="" loading="lazy" width="500" height="500">
                        <div class="home-value-copy">
                            <p class="section-eyebrow">Dichtbij &amp; duidelijk</p>
                            <h3>Alle servers in Nederland. Zonder cloud.</h3>
                            <p>Je weet waar je gegevens staan en welke regelgeving van toepassing is. Tijdens de intake bespreken we wat het beste bij je past.</p>
                        </div>
                    </article>
                    <article class="home-value">
                        <img src="{{ asset('images/square_compliance.png') }}" alt="" loading="lazy" width="500" height="500">
                        <div class="home-value-copy">
                            <p class="section-eyebrow">NEN7510 · BIO · NIS2</p>
                            <h3>Compliance, goed gedocumenteerd.</h3>
                            <p>Heeft jouw dienst specifieke compliance-eisen? Wij zorgen dat de benodigde documentatie netjes wordt aangeleverd.</p>
                        </div>
                    </article>
                </div>
            </section>

            <section class="home-contact" aria-labelledby="contact-title">
                <div>
                    <p class="section-eyebrow">Laten we kennismaken</p>
                    <h2 id="contact-title">Klaar voor de volgende stap?</h2>
                    <p>Vragen of jouw applicatie bij ons laten draaien? We denken graag met je mee.</p>
                    <div class="home-actions">
                        <a class="home-button home-button-primary" href="{{ route('contact') }}">Neem contact op <span aria-hidden="true">↗</span></a>
                        <a class="home-button home-button-secondary" href="tel:+31852012141">085-201-2141</a>
                    </div>
                </div>
                <div class="home-contact-details">
                    <p><strong>Direct contact</strong><br><a href="mailto:info@beheer42.nl">info@beheer42.nl</a></p>
                    <p><strong>Altijd bereikbaar bij storingen</strong><br>24 uur per dag, 7 dagen per week. Op andere vragen reageren we bij voorkeur binnen één werkdag.</p>
                </div>
            </section>
        </div>
    </div>
@endsection
