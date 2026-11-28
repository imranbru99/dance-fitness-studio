@extends('layouts.app')
@section('title', 'Contact Pulsegroove')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (615) 555-0163, WhatsApp, or send a note — Broadway studio classes open weekly.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (615) 555-0163</p>
                <p><strong>Email:</strong> hello@pulsegroove.example</p>
                <p><strong>Address:</strong> 1200 Broadway, Suite 140, Nashville, TN 37203</p>
                <p><strong>Hours:</strong> Mon–Thu 6a–8p · Fri 6a–7p · Sat 8a–12p · Sun community jam 10a</p>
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