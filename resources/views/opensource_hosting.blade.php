@extends('layouts.web')

@section('title', 'Open Source Hosting')

@section('content')
    <div class="container marketing py-5">
        <div class="section-intro">
            <p class="section-eyebrow">Open Source Hosting</p>
            <h1>Open Source is Gratis Software!</h1>
            <p>Zonder open source software zou de digitale wereld er heel anders uit zien. Het gebruik van open source software is echter niet altijd even eenvoudig. Vaak word alleen de ontwikkeling gesteund vanuit een community en zijn zaken zoals onderhoud, certificering, en hosting een bijzaak. Er zijn echter veel mogelijkheden om deze goed in te zetten en hierdoor de licentie kosten tot een minimum te beperken. We helpen je graag op weg.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <section class="service-card managed-hosting-phase h-100">
                    <span class="managed-hosting-phase-number" aria-hidden="true">01</span>
                    <h2>Software vinden</h2>
                    <p>Een digitale helpdesk? Een nieuw CRM systeem? of een volledige digitale werkplek omgeving? Er bestaat vaak een open source stuk software voor elke taak.</p>
                    <section class="managed-hosting-responsibilities">
                        <h4>Wat doen wij?</h4>
                        <ul>
                            <li>We zoeken samen naar het pakket wat het beste aansluit bij jouw wensen en beoordelen of deze geschikt is voor jouw organisatie.</li>
                            <li>Inschatting levensduur.</li>
                            <li>Ondersteuningsmogelijkheden d.m.v. externe of interne ontwikkeling.</li>
                        </ul>
                    </section>
                </section>
            </div>
            <div class="col-md-4">
                <section class="service-card managed-hosting-phase h-100">
                    <span class="managed-hosting-phase-number" aria-hidden="true">02</span>
                    <h2>Inrichting en Migratie</h2>
                    <p>De meeste open source software pakketten komen zonder enige inrichting. Rollen, gebruikers, templates, alles moet nog bedacht en ingericht worden.</p>
                    <section class="managed-hosting-responsibilities">
                        <h4>Wat doen wij?</h4>
                        <ul>
                            <li>Processen bekijken en technisch inrichten.</li>
                            <li>Configuratie van de applicatie.</li>
                            <li>Migratie van bestaande data of processen.</li>
                        </ul>
                    </section>
                </section>
            </div>
            <div class="col-md-4">
                <section class="service-card managed-hosting-phase h-100">
                    <span class="managed-hosting-phase-number" aria-hidden="true">03</span>
                    <h2>Hosting</h2>
                    <p>We richten een passende hostingomgeving in en installeren de software, zodat deze beschikbaar is voor jouw gebruikers.</p>
                    <section class="managed-hosting-responsibilities">
                        <h4>Wat doen wij?</h4>
                        <ul>
                            <li>Het inrichten van de omgeving zoals bekend uit stap 3 van onze <a href="{{ route('managed_hosting') }}">Managed Hosting</a> diensten.</li>
                        </ul>
                    </section>
                </section>
            </div>
        </div>
        <section class="opensource-logos mt-5" aria-labelledby="opensource-logos-title">
            <div class="section-intro">
                <p class="section-eyebrow">Enkele voorbeelden die we dagelijks onderhouden voor onze klanten</p>
            </div>
            <div class="opensource-logos-window">
                <div class="opensource-logos-track">
                    @foreach ([false, true] as $duplicate)
                        <div class="opensource-logos-group" @if ($duplicate) aria-hidden="true" @endif>
                            @foreach (['nextcloud' => 'Nextcloud', 'zammad' => 'Zammad', 'debian' => 'Debian', 'asterisk' => 'Asterisk', 'forgejo' => 'Forgejo', 'icinga' => 'Icinga', 'jitsi' => 'Jitsi', 'stalwart' => 'Stalwart', 'postgresql' => 'PostgreSQL', 'mysql' => 'MySQL', 'apache' => 'Apache', 'rabbitmq' => 'RabbitMQ', 'nginx' => 'NGINX', 'openproject' => 'OpenProject', 'mattermost' => 'Mattermost'] as $logo => $name)
                                <div class="opensource-logo">
                                    <img src="{{ asset('images/opensource/' . $logo . '.svg') }}" alt="">
                                    <span>{{ $name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
