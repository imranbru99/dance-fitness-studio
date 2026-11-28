@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulsegroove runs cardio dance, Latin groove, rhythm HIIT, beginner shine, bridal party workshops, and private choreography across Nashville.</p>
        <div class="grid-3">
            @foreach([
                ['cardio-dance','Cardio Dance','https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=1600&q=80'],
                ['latin-groove','Latin Groove','https://images.unsplash.com/photo-1547153760-18fc86324498?auto=format&fit=crop&w=1600&q=80'],
                ['rhythm-hiit','Rhythm HIIT','https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?auto=format&fit=crop&w=1600&q=80'],
                ['beginner-shine','Beginner Shine','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['bridal-party-workshop','Bridal Party Workshop','https://images.unsplash.com/photo-1511285560929-80b456fd646c?auto=format&fit=crop&w=1600&q=80'],
                ['private-choreography','Private Choreography','https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection