@extends('layouts.app')

@section('title', $course->title)
@section('description', $course->short_description)

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('courses.index') }}">Courses</a> / {{ $course->category?->name ?? 'Course' }}</div>
        <h1>{{ $course->title }}</h1>
        <p>By {{ $course->instructor_name }} · {{ \App\Models\Course::MODES[$course->mode] ?? '' }} course</p>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        @include('partials.flash', ['hideErrorSummary' => true])
        <div class="detail-layout">
            <div>
                <div class="detail-cover"><img src="{{ $course->thumbnailUrl() }}" alt="{{ $course->title }}"></div>

                <div class="facts">
                    <div class="fact"><small>Duration</small><b>{{ $course->duration ?: '—' }}</b></div>
                    <div class="fact"><small>Classes</small><b>{{ $course->classes_count ?: '—' }}</b></div>
                    <div class="fact"><small>Learning mode</small><b>{{ \App\Models\Course::MODES[$course->mode] ?? '—' }}</b></div>
                    <div class="fact"><small>Course fee</small><b>{{ $course->feeLabel() }}</b></div>
                    @if($course->schedule)<div class="fact"><small>Schedule</small><b>{{ $course->schedule }}</b></div>@endif
                </div>

                <div class="card">
                    <h3>About this course</h3>
                    <p class="muted"><b>{{ $course->short_description }}</b></p>
                    <div class="rich">{{ $course->description }}</div>
                </div>

                <div class="card" style="margin-top:20px;display:flex;gap:16px;align-items:center">
                    <div class="avatar" style="width:56px;height:56px;font-size:1.3rem">{{ mb_substr($course->instructor_name, 0, 1) }}</div>
                    <div>
                        <small class="muted">Instructor</small>
                        <h4 style="margin:0">{{ $course->instructor_name }}</h4>
                        @if($course->teacher?->background)<p class="muted" style="margin:4px 0 0;font-size:.9rem">{{ \Illuminate\Support\Str::limit($course->teacher->background, 200) }}</p>@endif
                    </div>
                </div>

                @if($course->canBePromoted())
                    <div class="card" style="margin-top:20px;background:var(--orange-soft);border-color:#fde3c2">
                        <h4 style="margin-bottom:4px">Are you the teacher of this course?</h4>
                        <p class="muted" style="margin-bottom:12px">Ask the LearnBridge team to run a marketing campaign and reach more students.</p>
                        <a href="{{ route('promote.create', $course) }}" class="btn btn-navy btn-sm">📣 Promote This Course</a>
                    </div>
                @endif
            </div>

            <aside class="sticky-box" id="enroll">
                <div class="card card-shadow enroll-box">
                    <h3>Enroll in this course</h3>
                    <p class="muted" style="font-size:.9rem">Fill in the form. No payment now — our team will call you with full details.</p>

                    <form method="post" action="{{ route('courses.enroll', $course) }}" data-guard novalidate>
                        @csrf
                        @include('partials.honeypot')
                        <div class="field">
                            <label>Student name <span class="req">*</span></label>
                            <input class="input" name="student_name" value="{{ old('student_name') }}" required maxlength="120">
                            @include('partials.field-error', ['name' => 'student_name'])
                        </div>
                        <div class="field">
                            <label>Guardian name <span class="opt">(optional)</span></label>
                            <input class="input" name="guardian_name" value="{{ old('guardian_name') }}">
                        </div>
                        <div class="field">
                            <label>Mobile number <span class="req">*</span></label>
                            <input class="input" name="phone" type="tel" inputmode="numeric" placeholder="01XXXXXXXXX" value="{{ old('phone') }}" required>
                            @include('partials.field-error', ['name' => 'phone'])
                        </div>
                        <div class="field">
                            <label>Student age or class <span class="opt">(optional)</span></label>
                            <input class="input" name="age_or_class" placeholder="e.g. Class 4 / 9 years" value="{{ old('age_or_class') }}">
                        </div>
                        <div class="field">
                            <label>Course</label>
                            <input class="input" value="{{ $course->title }}" disabled>
                        </div>
                        <div class="field">
                            <label>Message <span class="opt">(optional)</span></label>
                            <textarea class="input" name="message" rows="3" style="min-height:80px">{{ old('message') }}</textarea>
                        </div>
                        <button class="btn btn-primary btn-block">Submit Enrollment Request</button>
                    </form>
                </div>
            </aside>
        </div>

        @if($related->count())
            <h3 style="margin:48px 0 20px">Similar courses</h3>
            <div class="grid grid-3">
                @foreach($related as $course)
                    @include('partials.course-card')
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
