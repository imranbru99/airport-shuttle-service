@extends('layouts.app')

@section('title', 'RunwayLink Shuttle')
@section('meta_description', 'Shared-ride vans and private DEN transfers for Denver travelers — flight boards watched, curbside timed, and luggage counted before you roll.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>RunwayLink<br>Airport Shuttle</h1>
        <p>Shared-ride vans and private DEN transfers for Denver travelers — flight boards watched, curbside timed, and luggage counted before you roll.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a shuttle</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View transfer options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">RunwayLink offers shared-ride DEN shuttles, private transfers, hotel loops, group meet-and-greet, and delayed-flight hold coverage across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['shared-ride-den','Shared-Ride to DEN','Timed hotel pickups to the airport.','https://images.unsplash.com/photo-1544620341-11c6b0c8b0b0?auto=format&fit=crop&w=1600&q=80'],
                ['private-transfer','Private Transfer','Direct curb-to-curb with flight watch.','https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1600&q=80'],
                ['group-meet-greet','Group Meet & Greet','Named greeter for conferences.','https://images.unsplash.com/photo-1474302770737-173ee21bab63?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver flyers book RunwayLink</h2>
        <p class="lede">Shuttle ops who treat flight delays and curb windows as first-class data — not radio chatter.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Flight-aware dispatch</h3>
                <p>We watch boards and adjust pickup when your inbound slides.</p>
            </div>
            <div class="panel">
                <h3>Luggage counted</h3>
                <p>Bags are tagged on load so nothing rides the next loop.</p>
            </div>
            <div class="panel">
                <h3>ERP-run fleets</h3>
                <p>Trips, vehicles, invoices, and hotel blocks live in one admin.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the RunwayLink ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Trips today</div>
                    <div class="metric"><strong>$52k</strong> Pipeline</div>
                    <div class="metric"><strong>12</strong> Shuttles</div>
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
        <p class="lede">Practical notes for customers and crews.</p>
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
