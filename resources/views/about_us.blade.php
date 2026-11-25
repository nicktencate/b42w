@extends('layouts.web')

@section('title', 'Wij Zijn We')

@section('content')
    <div class="container marketing py-5">
        <div class="section-intro">
            <p class="section-eyebrow">KERNTEAM</p>
            <h1>Gedreven Operations Team</h1>
            <p>Een team van gedreven collegas die allemaal hun eigen expertise en werkwijze samen brengen om elk project een success te maken. We hebben elkaar ontmoet tijdens de Corona crisis en hebben samen met het Ministerie van Volksgezondheid, Welzijn en Sport alle systemen van de Corona pandemie verzorgt. Deze samenwerking beviel en verliep geruisloos en zonder stress. Nu het ministerie is gaan afschalen gaat het operations team zelfstandig verder.</p>
        </div>
        <div class="row g-4">
            @foreach ($teamMembers as $member)
            <div class="col-sm-6 col-lg-3">
                <section class="service-card h-100 text-center d-flex flex-column">
                    <img class="img-fluid mb-3" src="{{ asset('images/'. $member->getAvatar()) }}" alt="Team member profielfoto" />
                    <h2>{{ $member->getName() }}</h2>
                    <p>{{ $member->getTagLine() }}</p>
                    <p class="mt-auto"><a href="https://www.linkedin.com/in/{{ $member->getLinkedIn() }}"><img src="{{ asset('images/about_us_linkedin.png') }}" /></a></p>
                </section>
            </div>
            @endforeach
        </div>
        <div class="section-intro managed-hosting-cycle-intro pt-5">
            <p class="section-eyebrow">EXPERTS</p>
            <h2>Nog meer mensen!</h2>
            <p>We hebben in onze jaren veel experts leren kennen. We maken vaak gebruik van een flexibele schil medewerkers die ons komen helpen waar nodig. Denk hierbij aan gespecialiseerde collega's uit cybersecurity, cryptografie, en juridische zaken.</p>
        </div>
    </div>
@endsection
