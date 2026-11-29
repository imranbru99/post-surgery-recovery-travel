@extends('layouts.app')

@section('title', 'Recoverlane Travel Desk')
@section('meta_description', 'Houston post-surgery recovery travel with aftercare boards, transfer windows, and lodging holds on one chart - not a flight booking that loses the next companion seat.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Recoverlane<br>Travel Desk</h1>
        <p>Houston post-surgery recovery travel with aftercare boards, transfer windows, and lodging holds on one chart - not a flight booking that loses the next companion seat.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan recovery travel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse aftercare services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Recoverlane provides intake briefs, aftercare-match desks, recovery itinerary stacks, companion lodging logistics, transfer packet routing, and travel-week support across Houston post-surgery recovery corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Surgery and aftercare first.','https://images.unsplash.com/photo-1529070538774-18480cc96f47?auto=format&fit=crop&w=1600&q=80'],
                ['aftercare-match-desk','Aftercare Match Desk','Aftercare notes before deposits.','https://images.unsplash.com/photo-1569629743817-70ad039b0d0a?auto=format&fit=crop&w=1600&q=80'],
                ['recovery-itinerary','Recovery Itinerary','Days through last checkout close.','https://images.unsplash.com/photo-1537462715879-360eeb61a0ad?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Houston travelers choose Recoverlane</h2>
        <p class="lede">A post-surgery recovery travel desk that treats intake briefs, aftercare desks, and companion transfers as one continuum patients can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Aftercare boards that stick</h3>
                <p>Transfer notes and lodging windows live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Transfer windows that do not drift</h3>
                <p>Travel holds sit beside recovery maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run recovery travel ops</h3>
                <p>Trips, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Recoverlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Recovery trips in pipeline</div>
                    <div class="metric"><strong>$1.3M</strong> Booking pipeline</div>
                    <div class="metric"><strong>16</strong> Open intake slots</div>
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
