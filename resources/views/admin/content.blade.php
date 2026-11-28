@extends('admin.layout')

@section('title', 'Website Content')

@section('content')
<div class="page-title"><div><h1>Website Content Management</h1><p>Edit the text that appears on the public website without touching code.</p></div></div>
<div class="cols-2">
    <form method="post" action="{{ route('admin.content.update') }}" class="card">
        @csrf @method('PUT')
        <h3>Home page</h3>
        <div class="field"><label>Hero heading</label><input class="input" name="hero_title" value="{{ old('hero_title', $values['hero_title']) }}"></div>
        <div class="field"><label>Hero description</label><textarea class="input" name="hero_text" style="min-height:70px">{{ old('hero_text', $values['hero_text']) }}</textarea></div>
        <div class="field"><label>About LearnBridge</label><textarea class="input" name="about_text">{{ old('about_text', $values['about_text']) }}</textarea></div>
        <div class="field"><label>Handwriting section text</label><textarea class="input" name="handwriting_text" style="min-height:70px">{{ old('handwriting_text', $values['handwriting_text']) }}</textarea></div>
        <div class="field"><label>Teach with us text</label><textarea class="input" name="teach_text" style="min-height:70px">{{ old('teach_text', $values['teach_text']) }}</textarea></div>
        <h3 style="margin-top:20px">Contact information (header &amp; footer)</h3>
        <div class="row-2">
            <div class="field"><label>Phone</label><input class="input" name="contact_phone" value="{{ old('contact_phone', $values['contact_phone']) }}"></div>
            <div class="field"><label>Email</label><input class="input" name="contact_email" value="{{ old('contact_email', $values['contact_email']) }}"></div>
        </div>
        <div class="field"><label>Address</label><input class="input" name="contact_address" value="{{ old('contact_address', $values['contact_address']) }}"></div>
        <div class="row-2">
            <div class="field"><label>Facebook page URL</label><input class="input" name="facebook_url" value="{{ old('facebook_url', $values['facebook_url']) }}"></div>
            <div class="field"><label>Office hours</label><input class="input" name="office_hours" value="{{ old('office_hours', $values['office_hours']) }}"></div>
        </div>
        <button class="btn btn-primary">Save content</button>
    </form>
    <div>
        <div class="card">
            <h3>Testimonials</h3>
            @foreach($testimonials as $t)
                <div class="note"><div class="meta"><b>{{ $t->name }} · {{ $t->role }}</b>
                    <form method="post" action="{{ route('admin.testimonials.destroy', $t) }}">@csrf @method('DELETE')<button class="btn btn-sm" style="background:none;color:#b91c1c;padding:0">remove</button></form></div>
                    <p>{{ $t->body }}</p></div>
            @endforeach
            <form method="post" action="{{ route('admin.testimonials.store') }}" style="margin-top:14px">
                @csrf
                <div class="row-2"><div class="field"><input class="input" name="name" placeholder="Name" required></div><div class="field"><input class="input" name="role" placeholder="e.g. Guardian"></div></div>
                <div class="field"><textarea class="input" name="body" placeholder="What did they say?" required style="min-height:70px"></textarea></div>
                <button class="btn btn-navy">Add testimonial</button>
            </form>
        </div>
    </div>
</div>
@endsection
