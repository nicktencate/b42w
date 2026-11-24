@extends('layouts.web')

@section('title', 'Cookies')

@section('content')
    <div class="container marketing py-5">
        <div class="section-intro">
            <p class="section-eyebrow">Privacy</p>
            <h1>Alles wat prive is, moet ook zo blijven.</h1>
            <p></p>
            <img class="img"
                 height="100%"
                 role="img"
                 src="{{ asset('images/privacy_byte.png') }}" alt="Mascot Byte die tekst weg streept" />
        </div>
    </div>
@endsection
