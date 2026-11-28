@extends('layouts.app')

@section('title', 'Publish Your Course')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('teach') }}">Teach With Us</a> / Publish</div>
        <h1>Submit your course for review</h1>
        <p>Your course will not go live automatically. Our team checks every submission first.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container" style="max-width:860px">
        @include('partials.flash')
        <form method="post" action="{{ route('teach.store') }}" enctype="multipart/form-data" class="card card-shadow" data-guard novalidate>
            @csrf
            @include('partials.honeypot')

            <h3 class="form-section-title">Teacher information</h3>
            <div class="form-row">
                <div class="field">
                    <label>Teacher name <span class="req">*</span></label>
                    <input class="input" name="name" value="{{ old('name') }}" required>
                    @include('partials.field-error', ['name' => 'name'])
                </div>
                <div class="field">
                    <label>Mobile number <span class="req">*</span></label>
                    <input class="input" name="phone" type="tel" placeholder="01XXXXXXXXX" value="{{ old('phone') }}" required>
                    @include('partials.field-error', ['name' => 'phone'])
                </div>
            </div>
            <div class="field">
                <label>Email address <span class="opt">(optional)</span></label>
                <input class="input" name="email" type="email" value="{{ old('email') }}">
                @include('partials.field-error', ['name' => 'email'])
            </div>
            <div class="field">
                <label>Professional background <span class="opt">(optional)</span></label>
                <textarea class="input" name="background" placeholder="Your education, teaching experience, achievements…">{{ old('background') }}</textarea>
            </div>

            <h3 class="form-section-title">Course information</h3>
            <div class="form-row">
                <div class="field">
                    <label>Course title <span class="req">*</span></label>
                    <input class="input" name="title" value="{{ old('title') }}" required>
                    @include('partials.field-error', ['name' => 'title'])
                </div>
                <div class="field">
                    <label>Course category <span class="req">*</span></label>
                    <select class="input" name="category_id" required>
                        <option value="">Select a category</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @include('partials.field-error', ['name' => 'category_id'])
                </div>
            </div>
            <div class="field">
                <label>Course description <span class="req">*</span></label>
                <textarea class="input" name="description" rows="6" placeholder="What will students learn? Who is it for? How are classes run?">{{ old('description') }}</textarea>
                @include('partials.field-error', ['name' => 'description'])
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Course duration <span class="req">*</span></label>
                    <input class="input" name="duration" placeholder="e.g. 2 Months" value="{{ old('duration') }}">
                    @include('partials.field-error', ['name' => 'duration'])
                </div>
                <div class="field">
                    <label>Number of classes <span class="req">*</span></label>
                    <input class="input" name="classes_count" type="number" min="1" value="{{ old('classes_count') }}">
                    @include('partials.field-error', ['name' => 'classes_count'])
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Course fee in BDT <span class="opt">(optional)</span></label>
                    <input class="input" name="fee" type="number" min="0" value="{{ old('fee') }}">
                    @include('partials.field-error', ['name' => 'fee'])
                </div>
                <div class="field">
                    <label>Teaching method <span class="req">*</span></label>
                    <select class="input" name="teaching_method">
                        @foreach(\App\Models\Course::MODES as $k => $v)
                            <option value="{{ $k }}" @selected(old('teaching_method') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="field">
                <label>Course thumbnail or promotional image <span class="opt">(optional · JPG/PNG/WebP · max 2 MB)</span></label>
                <input class="input" name="thumbnail" type="file" accept="image/png,image/jpeg,image/webp">
                @include('partials.field-error', ['name' => 'thumbnail'])
            </div>
            <div class="field">
                <label>Additional information <span class="opt">(optional)</span></label>
                <textarea class="input" name="additional_info" rows="3">{{ old('additional_info') }}</textarea>
            </div>
            <button class="btn btn-primary">Submit Course for Review</button>
        </form>
    </div>
</section>
@endsection
