@extends('layouts.web')

@section('title', 'Contact')

@section('content')
    <div class="container marketing py-5">
        <div class="section-intro">
            <p class="section-eyebrow">Contact</p>
            <h1>Zo kan je ons bereiken</h1>
            <p>Heb je een vraag of kunnen we je ergens mee helpen? Neem gerust contact met ons op.</p>
        </div>
        <div class="row g-4 contact-options">
            <div class="col-md-6">
                <section class="service-card contact-card h-100">
                    <svg class="home-highlight-icon mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.4 2.8a2 2 0 0 1-.6 1.7L7.6 9.5a16 16 0 0 0 6.9 6.9l1.3-1.3a2 2 0 0 1 1.7-.6l2.8.4a2 2 0 0 1 1.7 2Z"/></svg>
                    <h2>Telefoon</h2>
                    <p class="contact-card-intro">Spreek ons direct over je vraag.</p>
                    <a class="contact-card-link" href="tel:+31852012141">085-201-2141</a>
                    <div class="contact-card-details">
                        <p><strong>Bereikbaarheid</strong><br>Maandag tot vrijdag van 09:00 tot 21:00.</p>
                        <p><strong>Bij een storing</strong><br>Zorg dat je telefoonnummer bij ons bekend is of toets optie 9 om direct geholpen te worden.</p>
                    </div>
                </section>
            </div>
            <div class="col-md-6">
                <section class="service-card contact-card h-100">
                    <svg class="home-highlight-icon mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <h2>E-mail</h2>
                    <p class="contact-card-intro">Stuur ons een bericht wanneer het jou uitkomt.</p>
                    <a class="contact-card-link" href="mailto:info@beheer42.nl">info@beheer42.nl</a>
                    <div class="contact-card-details">
                        <p><strong>Algemene helpdesk</strong><br>Bereikbaar van 09:00 tot 17:00.</p>
                        <p><strong>Technische vragen en storingen</strong><br>Voor technische vragen, storingen of spoed mail dan naar <a href="mailto:helpdesk@beheer42.nl">helpdesk@beheer42.nl</a>.</p>
                    </div>
                </section>
            </div>
        </div>
        <section class="contact-company" aria-labelledby="contact-company-title">
            <div class="contact-company-heading">
                <svg class="home-highlight-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 21v-4h6v4M8 7h1m6 0h1M8 11h1m6 0h1"/></svg>
                <div><p class="section-eyebrow">Beheer42</p><h2 id="contact-company-title">Bedrijfsgegevens</h2></div>
            </div>
            <dl class="contact-company-details">
                <div><dt>Bankrekening</dt><dd>NL61 INGB 0007 1163 94</dd></div>
                <div><dt>KvK-nummer</dt><dd>65221761</dd></div>
            </dl>
        </section>
    </div>
@endsection
