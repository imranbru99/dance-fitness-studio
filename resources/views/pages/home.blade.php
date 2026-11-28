@extends('layouts.app')

@section('title', 'Pulsegroove Studio')
@section('meta_description', 'Pulsegroove Studio is a Nashville dance fitness studio for cardio dance, rhythm HIIT, and community classes with membership ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pulsegroove<br>Studio</h1>
        <p>Dance fitness with Music City energy — cardio choreography, rhythm HIIT, and community jams tracked from first class pack to unlimited.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Grab a class pass</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse formats</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulsegroove runs cardio dance, Latin groove, rhythm HIIT, beginner shine, bridal party workshops, and private choreography across Nashville.</p>
        <div class="grid-3">
            @foreach([
                ['cardio-dance','Cardio Dance','Full-body choreography with coach cues.','https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=1600&q=80'],
                ['latin-groove','Latin Groove','Salsa-inspired cardio with footwork focus.','https://images.unsplash.com/photo-1547153760-18fc86324498?auto=format&fit=crop&w=1600&q=80'],
                ['rhythm-hiit','Rhythm HIIT','Intervals set to playlist peaks.','https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Nashville moves at Pulsegroove</h2>
        <p class="lede">Instructors who teach cues clearly — playlists with purpose, inclusive rooms, and packs that stay documented.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Choreo you can learn</h3>
                <p>Layers build so every level leaves sweaty and successful.</p>
            </div>
            <div class="panel">
                <h3>Inclusive rooms</h3>
                <p>Beginner shine classes welcome first-timers without spotlight pressure.</p>
            </div>
            <div class="panel">
                <h3>ERP-run packs</h3>
                <p>Passes, workshops, and invoices sync so every dancer has a next slot.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pulsegroove ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>268</strong> Active passes</div>
                    <div class="metric"><strong>$33k</strong> MRR</div>
                    <div class="metric"><strong>96</strong> Classes / mo</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and staff.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection