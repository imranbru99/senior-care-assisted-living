@extends('layouts.app')
@section('title', 'Contact Oakmere')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (608) 555-0194, WhatsApp, or send a note — Madison, WI crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (608) 555-0194</p>
                <p><strong>Email:</strong> hello@oakmeresenior.example</p>
                <p><strong>Address:</strong> 4802 Sheboygan Avenue, Madison, WI 53705</p>
                <p><strong>Hours:</strong> Community tours daily 10am–4pm · care team on-site 24/7</p>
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
