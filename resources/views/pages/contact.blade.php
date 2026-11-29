@extends('layouts.app')
@section('title', 'Contact Recoverlane')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (713) 555-4925, WhatsApp, or send a note — Houston, TX crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (713) 555-4925</p>
                <p><strong>Email:</strong> hello@recoverlane.example</p>
                <p><strong>Address:</strong> 2800 Post Oak Boulevard, Suite 1600, Houston, TX 77056</p>
                <p><strong>Hours:</strong> Mon-Fri 8am-6pm · Saturday aftercare desks 9am-12pm · Travel-week support by chat</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
