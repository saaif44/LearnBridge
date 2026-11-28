@extends('admin.layout')

@section('title', $enrollment->student_name)

@section('content')
<div class="page-title">
    <div><h1>{{ $enrollment->student_name }}</h1><p>Enrollment request #{{ $enrollment->id }} · {{ $enrollment->created_at->format('d M Y, h:i A') }}</p></div>
    <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline">← All requests</a>
</div>
<div class="cols-2">
    <div>
        <div class="card">
            <div class="card-head"><h3>Request details</h3><span class="badge {{ status_class($enrollment->status) }}">{{ $enrollment->statusLabel() }}</span></div>
            <dl class="kv">
                <dt>Student name</dt><dd>{{ $enrollment->student_name }}</dd>
                <dt>Guardian name</dt><dd>{{ $enrollment->guardian_name ?: '—' }}</dd>
                <dt>Mobile number</dt><dd><a href="tel:{{ $enrollment->phone }}"><b>{{ $enrollment->phone }}</b></a></dd>
                <dt>Age / class</dt><dd>{{ $enrollment->age_or_class ?: '—' }}</dd>
                <dt>Course</dt><dd>@if($enrollment->course)<a href="{{ route('admin.courses.edit', $enrollment->course) }}">{{ $enrollment->course->title }}</a>@endif</dd>
                <dt>Message</dt><dd>{{ $enrollment->message ?: '—' }}</dd>
                <dt>Submitted</dt><dd>{{ $enrollment->created_at->format('d M Y, h:i A') }} ({{ $enrollment->created_at->diffForHumans() }})</dd>
            </dl>
        </div>
        @include('admin._notes', ['model' => $enrollment, 'type' => 'enrollment'])
    </div>
    <div>
        @include('admin._status', ['action' => route('admin.enrollments.update', $enrollment), 'statuses' => \App\Models\Enrollment::STATUSES, 'current' => $enrollment->status])
        <div class="card">
            <h3>Quick actions</h3>
            <a href="tel:{{ $enrollment->phone }}" class="btn btn-success" style="margin-bottom:8px">📞 Call {{ $enrollment->phone }}</a><br>
            <a href="https://wa.me/88{{ ltrim(preg_replace('/^\+?88/', '', $enrollment->phone), '') }}" target="_blank" class="btn btn-outline" style="margin-bottom:8px">WhatsApp</a>
            <form method="post" action="{{ route('admin.enrollments.destroy', $enrollment) }}" onsubmit="return confirm('Delete this request permanently?')">@csrf @method('DELETE')<button class="btn btn-danger">Delete request</button></form>
        </div>
    </div>
</div>
@endsection
