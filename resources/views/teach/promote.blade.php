@extends('layouts.app')

@section('title', 'Promote ' . $course->title)

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a> / Promote</div>
        <h1>Promotion request</h1>
        <p>The marketing plan, budget and campaign details will be discussed with you by phone.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container" style="max-width:760px">
        @include('partials.flash')
        <form method="post" action="{{ route('promote.store', $course) }}" class="card card-shadow" data-guard novalidate>
            @csrf
            @include('partials.honeypot')
            <div class="field">
                <label>Course name</label>
                <input class="input" value="{{ $course->title }}" disabled>
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Teacher name <span class="req">*</span></label>
                    <input class="input" name="teacher_name" value="{{ old('teacher_name', $course->teacher?->name) }}">
                    @include('partials.field-error', ['name' => 'teacher_name'])
                </div>
                <div class="field">
                    <label>Mobile number <span class="req">*</span></label>
                    <input class="input" name="phone" type="tel" value="{{ old('phone') }}" placeholder="01XXXXXXXXX">
                    @include('partials.field-error', ['name' => 'phone'])
                </div>
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Promotion objective <span class="opt">(optional)</span></label>
                    <select class="input" name="objective">
                        <option value="">Select</option>
                        @foreach(['Get more enrollments', 'Brand awareness', 'Launch a new batch', 'Fill remaining seats'] as $o)
                            <option @selected(old('objective') === $o)>{{ $o }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Preferred marketing budget <span class="opt">(optional)</span></label>
                    <input class="input" name="budget" placeholder="e.g. 5,000 – 10,000 BDT" value="{{ old('budget') }}">
                </div>
            </div>
            <div class="field">
                <label>Target audience <span class="opt">(optional)</span></label>
                <input class="input" name="target_audience" placeholder="e.g. Class 6–8 students in Dhaka" value="{{ old('target_audience') }}">
            </div>
            <div class="field">
                <label>Additional message <span class="opt">(optional)</span></label>
                <textarea class="input" name="message">{{ old('message') }}</textarea>
            </div>
            <button class="btn btn-primary">Submit Promotion Request</button>
        </form>
    </div>
</section>
@endsection
