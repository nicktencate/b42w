@extends('layouts.web')

@section('title', 'Managed Hosting')

@section('content')
    <div class="container marketing managed-hosting py-5">
        <div class="section-intro managed-hosting-intro">
            <p class="section-eyebrow">Managed Hosting</p>
            <h1>Jouw software onder ons beheer.</h1>
            <p>Met managed hosting besteed je het beheer van je hostingomgeving uit, zodat jij je kunt richten op je organisatie, dienstverlening, en software ontwikkeling.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <section class="service-card h-100">
                    <h2>Beheer en onderhoud</h2>
                    <p>Een goed onderhouden hostingomgeving vormt de basis voor betrouwbare software. We helpen je met het beheer en onderhoud van de omgeving waarop jouw toepassingen draaien.</p>
                </section>
            </div>
            <div class="col-md-6">
                <section class="service-card h-100">
                    <h2>"Do one thing and do it well"</h2>
                    <p>Iedere organisatie heeft zijn eigen kracht. Een enkele organisatie kan nooit goed zijn in alles, vandaar dat wij deze zorgen van je overnemen. Zo hoef je geen aandacht te besteden aan het oprichten van een volledig operations team en hou je ruimte over het doorontwikkelen van je bedrijf.</p>
                </section>
            </div>
        </div>
        <div class="section-intro managed-hosting-cycle-intro pt-5">
            <p class="section-eyebrow">WAT DOEN WE NU PRECIES?</p>
            <h2>De fases van de softwarecyclus</h2>
            <p>Elke fase vraagt om een omgeving die past bij de werkzaamheden en verantwoordelijkheden. Naarmate je richting de productieomgeving gaat word de rol van Beheer42 steeds groter.</p>
        </div>
        <div class="row g-4 managed-hosting-phases">
            <div class="col-md-4">
                <section class="service-card managed-hosting-phase h-100 d-flex flex-column">
                    <div class="flex-grow-1">
                        <span class="managed-hosting-phase-number" aria-hidden="true">01</span>
                        <h3>Ontwikkeling</h3>
                        <p>In de ontwikkelomgeving bouwen en verbeteren ontwikkelaars de software. De omgeving biedt ruimte om wijzigingen uit te proberen zonder de productieomgeving te beïnvloeden.</p>
                    </div>
                    <section class="managed-hosting-responsibilities">
                        <h4>Wat doen wij?</h4>
                        <ul>
                            <li>Meedenken over bepaalde onderwerpen zoals high availability, opslag, en beveiliging.</li>
                        </ul>
                    </section>
                </section>
            </div>
            <div class="col-md-4">
                <section class="service-card managed-hosting-phase h-100 d-flex flex-column">
                    <div class="flex-grow-1">
                        <span class="managed-hosting-phase-number" aria-hidden="true">02</span>
                        <h3>Testen</h3>
                        <p>In de testomgeving worden wijzigingen gecontroleerd op werking, veiligheid en samenhang. Zo kunnen problemen worden ontdekt en opgelost voordat de software live gaat.</p>
                    </div>
                    <section class="managed-hosting-responsibilities">
                        <h4>Wat doen wij?</h4>
                        <ul>
                            <li>We kijken graag mee wat de software precies doet en hoe de rollen van gebruikers, beheerders en rapporteurs worden ingevuld.</li>
                            <li>Een offerte maken voor een productieomgeving.</li>
                        </ul>
                    </section>
                </section>
            </div>
            <div class="col-md-4">
                <section class="service-card managed-hosting-phase h-100 d-flex flex-column">
                    <div class="flex-grow-1">
                        <span class="managed-hosting-phase-number" aria-hidden="true">03</span>
                        <h3>Acceptatie</h3>
                        <p>In de acceptatieomgeving is de software beschikbaar voor jou als klant of partner. Hier wordt alles ingericht zoals op de toekomstige productieomgeving, alleen wat kleiner.</p>
                    </div>
                    <section class="managed-hosting-responsibilities">
                        <h4>Wat doen wij?</h4>
                        <ul>
                            <li>Deze omgeving is volledig in ons beheer en vormt de basis voor onze dienstverlening in de productieomgeving.</li>
                            <li>Hier zullen we verschillende scenarios bedenken en oefenen zoals de 'backup and restore' procedure.</li>
                            <li>Nieuwe versies van de software, het besturingssysteem en de beveiligingseisen gecontroleeren.</li>
                        </ul>
                    </section>
                </section>
            </div>
            <div class="col-md-6">
                <section class="service-card managed-hosting-phase h-100 d-flex flex-column">
                    <div class="flex-grow-1">
                        <span class="managed-hosting-phase-number" aria-hidden="true">04</span>
                        <h3>Productieomgeving</h3>
                        <p>Dit is de belangrijkste omgeving, namelijk waar de klant gebruik van maakt. We zorgen ervoor dat deze omgeving 24/7 online is en blijft functioneren. Om dit goed te kunnen doen dragen wij zorg voor het onderstaande:</p>
                    </div>
                    <section class="managed-hosting-responsibilities">
                        <h4>Wat doen wij?</h4>
                        <ul>
                            <li>Monitoring</li>
                            <li>Onderhoud van het besturingssysteem</li>
                            <li>Beveiligingsupdates</li>
                            <li>Audits</li>
                            <li>Certificaten</li>
                            <li>Koppelingen</li>
                            <li>Back-ups</li>
                        </ul>
                    </section>
                </section>
            </div>
            <div class="col-md-6">
                <section class="service-card managed-hosting-phase h-100 d-flex flex-column">
                    <div class="flex-grow-1">
                        <span class="managed-hosting-phase-number" aria-hidden="true">05</span>
                        <h3>Langdurige productieondersteuning</h3>
                        <p>Zodra een dienst draait wordt het ontwikkelteam vaak afgeschaald of het contract met het ontwikkelbedrijf opgezegd. De dienst moet echter blijven draaien en aan de laatste eisen voldoen. Naast onze dienstverlening uit stap 4 zorgen we dan ook voor het onderstaande:</p>
                    </div>
                    <section class="managed-hosting-responsibilities">
                        <h4>Wat doen wij?</h4>
                        <ul>
                            <li>Softwareonderhoud (ontwikkeling)</li>
                            <li>Archivering</li>
                            <li>Reguliere pentests</li>
                        </ul>
                    </section>
                </section>
            </div>
        </div>
    </div>
@endsection
