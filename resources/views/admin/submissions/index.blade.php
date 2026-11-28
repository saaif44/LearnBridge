@extends('admin.layout')

@section('title', 'Course Submissions')

@section('content')
<div class="page-title"><div><h1>Course Submission &amp; Approval</h1><p>Courses sent by teachers. Nothing is published until you approve it.</p></div></div>
<div class="tabs">
    <a href="{{ route('admin.submissions.index') }}" class="{{ request('status') ? '' : 'on' }}">All<span>{{ $counts->sum() }}</span></a>
    @foreach(\App\Models\CourseSubmission::STATUSES as $k => $v)
        <a href="{{ route('admin.submissions.index', ['status' => $k]) }}" class="{{ request('status') === $k ? 'on' : '' }}">{{ $v }}<span>{{ $counts[$k] ?? 0 }}</span></a>
    @endforeach
</div>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Course</th><th>Teacher</th><th>Category</th><th>Duration</th><th>Fee</th><th>Submitted</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($submissions as $s)
            <tr>
                <td><b>{{ $s->title }}</b></td>
                <td>{{ $s->teacher->name }}<br><small class="muted">{{ $s->teacher->phone }}</small></td>
                <td>{{ $s->category?->name ?? '—' }}</td>
                <td>{{ $s->duration }} · {{ $s->classes_count }} cls</td>
                <td>{{ $s->fee ? '৳' . number_format($s->fee) : '—' }}</td>
                <td class="muted">{{ $s->created_at->format('d M Y') }}</td>
                <td><span class="badge {{ status_class($s->status) }}">{{ $s->statusLabel() }}</span></td>
                <td class="actions"><a href="{{ route('admin.submissions.show', $s) }}" class="btn btn-outline btn-sm">Review</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">No submissions.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $submissions->links('partials.pagination') }}
@endsection
