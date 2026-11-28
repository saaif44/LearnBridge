@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / Contact</div>
        <h1>Contact Us</h1>
        <p>Questions about a course, teaching or the practice tool? We are happy to help.</p>
    </div>
</section>
<section class="section-sm">
    <div class="container grid grid-2">
        <div class="card card-shadow">
            <h3>Send us a message</h3>
            @include('partials.flash')
            <form method="post" action="{{ route('contact.send') }}" data-guard novalidate>
                @csrf
                @include('partials.honeypot')
                <div class="form-row">
                    <div class="field"><label>Your name <span class="req">*</span></label><input class="input" name="name" value="{{ old('name') }}">@include('partials.field-error', ['name' => 'name'])</div>
                    <div class="field"><label>Mobile <span class="req">*</span></label><input class="input" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX">@include('partials.field-error', ['name' => 'phone'])</div>
                </div>
                <div class="field"><label>Email <span class="opt">(optional)</span></label><input class="input" name="email" type="email" value="{{ old('email') }}">@include('partials.field-error', ['name' => 'email'])</div>
                <div class="field"><label>Message <span class="req">*</span></label><textarea class="input" name="message">{{ old('message') }}</textarea>@include('partials.field-error', ['name' => 'message'])</div>
                <button class="btn btn-primary">Send Message</button>
            </form>
        </div>
        <div>
            <div class="card" style="margin-bottom:16px"><div class="feature"><div class="ico">📍</div><div><h4>Office</h4><p>{{ setting('contact_address', 'Shantinagar, Dhaka') }}</p></div></div></div>
            <div class="card" style="margin-bottom:16px"><div class="feature"><div class="ico">📞</div><div><h4>Phone</h4><p>{{ setting('contact_phone', '+880 1700-000000') }}</p></div></div></div>
            <div class="card" style="margin-bottom:16px"><div class="feature"><div class="ico">✉</div><div><h4>Email</h4><p>{{ setting('contact_email', 'hello@learnbridge.com.bd') }}</p></div></div></div>
            <div class="card"><div class="feature"><div class="ico">🕘</div><div><h4>Office hours</h4><p>{{ setting('office_hours', 'Sat – Thu, 10am – 8pm') }}</p></div></div></div>
        </div>
    </div>
</section>
@endsection
