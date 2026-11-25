@extends('layouts.web')

@section('title', 'Contact')

@section('content')
    <div class="container marketing py-5">
        <div class="section-intro">
            <p class="section-eyebrow">Contact</p>
            <h1>Zo kan je ons bereiken</h1>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6">
                <section class="service-card contact-card h-100">
                    <h2>Telefoon</h2>
                    <a class="contact-card-link" href="tel:+31852012141">085-201-2141</a>
                    <div class="contact-card-details">
                        <p><strong>Bereikbaarheid</strong><br>Maandag tot vrijdag van 09:00 tot 21:00.</p>
                        <p><strong>Bij een storing</strong><br>Zorg dat je telefoonnummer bij ons bekend is of toets optie 9 om direct geholpen te worden.</p>
                    </div>
                </section>
            </div>
            <div class="col-md-6">
                <section class="service-card contact-card h-100">
                    <h2>E-mail</h2>
                    <a class="contact-card-link" href="mailto:info@beheer42.nl">info@beheer42.nl</a>
                    <div class="contact-card-details">
                        <p><strong>Algemene helpdesk</strong><br>Bereikbaar van 09:00 tot 17:00.</p>
                        <p><strong>Technische vragen en storingen</strong><br>Voor technische vragen, storingen of spoed mail dan naar <a href="mailto:helpdesk@beheer42.nl">helpdesk@beheer42.nl</a>.</p>
                    </div>
                </section>
            </div>
            <div class="col-md-6">
                <section class="service-card contact-card h-100">
                    <h2>Bedrijfsgegevens</h2>
                    <div class="contact-card-details">
                        <p><strong>Bankrekening</strong><br>NL61 INGB 0007 1163 94</p>
                        <p><strong>KvK-nummer</strong><br>65221761</p>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
