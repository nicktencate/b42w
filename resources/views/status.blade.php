@extends('layouts.web')

@section('title', 'Network Status')

@section('content')
    <div class="container marketing py-5">
        <div class="section-intro">
            <p class="section-eyebrow">Network Status</p>
            <h1>Geen recente incidenten</h1>
            <p>Indien er problemen zijn ergens met onze dienstverlening zie je dat hier.</p>
            <img class="img"
                 height="100%"
                 role="img"
                 src="{{ asset('images/status_byte_green.png') }}" alt="Mascot Byte kijkt naar een groen stoplicht" />
        </div>
    </div>
@endsection
