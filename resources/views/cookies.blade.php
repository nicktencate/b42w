@extends('layouts.web')

@section('title', 'Cookies')

@section('content')
    <div class="container marketing py-5">
        <div class="section-intro">
            <p class="section-eyebrow">Cookies</p>
            <h1>Geen cookies op deze website.</h1>
            <p>Wij gebruiken geen cookies op de website van Beheer42.</p>
            <img class="img"
                 height="100%"
                 role="img"
                 src="{{ asset('images/cookies_byte.png') }}" alt="Mascot Byte eating chocolate chip cookies" />
        </div>
    </div>
@endsection
