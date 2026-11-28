@extends('layouts.app')

@section('title', 'Teach With LearnBridge')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / Teach With Us</div>
        <h1>Teach With Learn Bridge</h1>
        <p>Are you a teacher, instructor, or professional with knowledge and skills to share? Publish your course through Learn Bridge and connect with students interested in learning from you.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @include('partials.flash')
        <div class="grid grid-2">
            <div class="card card-shadow">
                <div class="feature" style="margin-bottom:16px"><div class="ico">📘</div><div><h3 style="margin:0">Publish Your Course</h3><p>For new instructors</p></div></div>
                <p class="muted">Tell us about yourself and your course. Our team reviews every submission, may call you to discuss details, and publishes the course once it is approved.</p>
                <ol class="muted" style="padding-left:18px;font-size:.92rem">
                    <li>Fill in the course submission form</li>
                    <li>We review and contact you if needed</li>
                    <li>Your course goes live on LearnBridge</li>
                </ol>
                <a href="{{ route('teach.create') }}" class="btn btn-primary">Publish Your Course</a>
            </div>
            <div class="card card-shadow">
                <div class="feature" style="margin-bottom:16px"><div class="ico">📣</div><div><h3 style="margin:0">Promote Your Course</h3><p>For teachers already on LearnBridge</p></div></div>
                <p class="muted">Already have a published course? Ask our marketing team for help reaching more students. We discuss the plan, budget and audience with you directly.</p>
                <ol class="muted" style="padding-left:18px;font-size:.92rem">
                    <li>Find your published course</li>
                    <li>Send a promotion request</li>
                    <li>We call you to plan the campaign</li>
                </ol>
                <a href="{{ route('teach.promote') }}" class="btn btn-navy">Promote Your Course</a>
            </div>
        </div>
        <p class="center muted" style="margin-top:28px">{{ $teacherCourses }} courses on LearnBridge are already published by independent teachers.</p>
    </div>
</section>
@endsection
