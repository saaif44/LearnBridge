@extends('admin.layout')

@section('title', 'Promotion request')

@section('content')
<div class="page-title"><div><h1>Promotion request #{{ $promotion->id }}</h1><p>{{ $promotion->created_at->format('d M Y, h:i A') }}</p></div><a href="{{ route('admin.promotions.index') }}" class="btn btn-outline">← All requests</a></div>
<div class="cols-2">
    <div>
        <div class="card">
            <div class="card-head"><h3>Request details</h3><span class="badge {{ status_class($promotion->status) }}">{{ $promotion->statusLabel() }}</span></div>
            <dl class="kv">
                <dt>Teacher name</dt><dd>{{ $promotion->teacher_name }}</dd>
                <dt>Mobile</dt><dd><a href="tel:{{ $promotion->phone }}"><b>{{ $promotion->phone }}</b></a></dd>
                <dt>Course</dt><dd>@if($promotion->course)<a href="{{ route('admin.courses.edit', $promotion->course) }}">{{ $promotion->course->title }}</a>@endif</dd>
                <dt>Objective</dt><dd>{{ $promotion->objective ?: '—' }}</dd>
                <dt>Preferred budget</dt><dd>{{ $promotion->budget ?: '—' }}</dd>
                <dt>Target audience</dt><dd>{{ $promotion->target_audience ?: '—' }}</dd>
                <dt>Message</dt><dd>{{ $promotion->message ?: '—' }}</dd>
            </dl>
        </div>
        @include('admin._notes', ['model' => $promotion, 'type' => 'promotion'])
    </div>
    <div>
        @include('admin._status', ['action' => route('admin.promotions.update', $promotion), 'statuses' => \App\Models\PromotionRequest::STATUSES, 'current' => $promotion->status])
        @if($promotion->course?->teacher)
            <div class="card"><h3>Teacher on record</h3><a href="{{ route('admin.teachers.show', $promotion->course->teacher) }}">{{ $promotion->course->teacher->name }}</a><br><span class="muted">{{ $promotion->course->teacher->phone }}</span></div>
        @endif
    </div>
</div>
@endsection
