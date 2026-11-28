@extends('admin.layout')

@section('title', 'Enrollments')

@section('content')
<div class="page-title">
    <div><h1>Student Enrollment Requests</h1><p>Call the student or guardian, then update the status and add notes.</p></div>
    <a href="{{ route('admin.enrollments.export', request()->query()) }}" class="btn btn-outline">⬇ Export CSV</a>
</div>

<div class="tabs">
    <a href="{{ route('admin.enrollments.index', request()->except('status', 'page')) }}" class="{{ request('status') ? '' : 'on' }}">All<span>{{ $counts->sum() }}</span></a>
    @foreach(\App\Models\Enrollment::STATUSES as $k => $v)
        <a href="{{ route('admin.enrollments.index', array_merge(request()->except('page'), ['status' => $k])) }}" class="{{ request('status') === $k ? 'on' : '' }}">{{ $v }}<span>{{ $counts[$k] ?? 0 }}</span></a>
    @endforeach
</div>

<form class="filters" method="get">
    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input class="input" name="q" placeholder="Name or mobile" value="{{ request('q') }}">
    <select class="input" name="course_id"><option value="">All courses</option>
        @foreach($courses as $c)<option value="{{ $c->id }}" @selected(request('course_id') == $c->id)>{{ $c->title }}</option>@endforeach
    </select>
    <button class="btn btn-navy">Filter</button>
</form>

<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Student</th><th>Guardian</th><th>Mobile</th><th>Course</th><th>Submitted</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($enrollments as $e)
            <tr>
                <td><b>{{ $e->student_name }}</b>@if($e->age_or_class)<br><small class="muted">{{ $e->age_or_class }}</small>@endif</td>
                <td>{{ $e->guardian_name ?: '—' }}</td>
                <td><a href="tel:{{ $e->phone }}">{{ $e->phone }}</a></td>
                <td>{{ \Illuminate\Support\Str::limit($e->course?->title, 30) }}</td>
                <td class="muted">{{ $e->created_at->format('d M Y, h:i A') }}</td>
                <td><span class="badge {{ status_class($e->status) }}">{{ $e->statusLabel() }}</span></td>
                <td class="actions"><a href="{{ route('admin.enrollments.show', $e) }}" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No enrollment requests found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $enrollments->links('partials.pagination') }}
@endsection
