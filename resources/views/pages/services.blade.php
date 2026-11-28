@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">RunwayLink offers shared-ride DEN shuttles, private transfers, hotel loops, group meet-and-greet, and delayed-flight hold coverage across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['shared-ride-den','Shared-Ride to DEN','https://images.unsplash.com/photo-1544620341-11c6b0c8b0b0?auto=format&fit=crop&w=1600&q=80'],
                ['private-transfer','Private Transfer','https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1600&q=80'],
                ['hotel-loop','Hotel Loop Service','https://images.unsplash.com/photo-1474302770737-173ee21bab63?auto=format&fit=crop&w=1600&q=80'],
                ['group-meet-greet','Group Meet & Greet','https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1600&q=80'],
                ['delay-hold','Delay Hold Coverage','https://images.unsplash.com/photo-1556388158-158ea5ccacbd?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-account','Corporate Account Trips','https://images.unsplash.com/photo-1569154941061-e231b4725ef1?auto=format&fit=crop&w=1600&q=80'],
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
