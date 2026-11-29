@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Recoverlane provides intake briefs, aftercare-match desks, recovery itinerary stacks, companion lodging logistics, transfer packet routing, and travel-week support across Houston post-surgery recovery corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','https://images.unsplash.com/photo-1529070538774-18480cc96f47?auto=format&fit=crop&w=1600&q=80'],
                ['aftercare-match-desk','Aftercare Match Desk','https://images.unsplash.com/photo-1569629743817-70ad039b0d0a?auto=format&fit=crop&w=1600&q=80'],
                ['recovery-itinerary','Recovery Itinerary','https://images.unsplash.com/photo-1537462715879-360eeb61a0ad?auto=format&fit=crop&w=1600&q=80'],
                ['companion-lodging','Companion Lodging','https://images.unsplash.com/photo-1518834107812-67b0b7c58434?auto=format&fit=crop&w=1600&q=80'],
                ['transfer-packet','Transfer Packet','https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1600&q=80'],
                ['travel-week-support','Travel-Week Support','https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1600&q=80'],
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
