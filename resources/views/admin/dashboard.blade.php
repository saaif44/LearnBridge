@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="page-title">
    <div><h1>Welcome back, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1><p>Here is what is happening on LearnBridge today.</p></div>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">+ New course</a>
</div>

<div class="stats">
    <div class="stat"><small>Total Courses</small><strong>{{ $stats['courses'] }}</strong><span class="sub">{{ $stats['published'] }} published</span></div>
    <div class="stat"><small>Enrollment Requests</small><strong>{{ $stats['enrollments'] }}</strong><span class="sub">{{ $stats['new_leads'] }} new leads</span></div>
    <div class="stat"><small>Teacher Submissions</small><strong>{{ $stats['submissions'] }}</strong><span class="sub">{{ $stats['pending'] }} pending approval</span></div>
    <div class="stat"><small>Promotion Requests</small><strong>{{ $stats['promotions'] }}</strong><span class="sub">{{ $stats['new_promotions'] }} new</span></div>
</div>

<div class="cols-2">
    <div>
        <div class="card">
            <div class="card-head"><h3>Enrollment requests · last 14 days</h3></div>
            @php $max = max(1, $chart->max('count')); @endphp
            <div class="chart">
                @foreach($chart as $d)
                    <div class="bar" title="{{ $d['label'] }}: {{ $d['count'] }}">
                        <b>{{ $d['count'] ?: '' }}</b>
                        <i style="height: {{ round($d['count'] / $max * 100) }}%"></i>
                        <span>{{ $d['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3>Latest enrollment requests</h3><a href="{{ route('admin.enrollments.index') }}">View all →</a></div>
            <div class="table-wrap" style="border:0">
                <table class="table">
                    <thead><tr><th>Student</th><th>Mobile</th><th>Course</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                    @forelse($latestEnrollments as $e)
                        <tr>
                            <td><a href="{{ route('admin.enrollments.show', $e) }}"><b>{{ $e->student_name }}</b></a></td>
                            <td>{{ $e->phone }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($e->course?->title, 26) }}</td>
                            <td><span class="badge {{ status_class($e->status) }}">{{ $e->statusLabel() }}</span></td>
                            <td class="muted">{{ $e->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No enrollment requests yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-head"><h3>Pending course approvals</h3><a href="{{ route('admin.submissions.index', ['status' => 'pending_review']) }}">All →</a></div>
            @forelse($pendingSubmissions as $s)
                <div class="list-item">
                    <div><a href="{{ route('admin.submissions.show', $s) }}"><b>{{ $s->title }}</b></a><br><small class="muted">{{ $s->teacher->name }} · {{ $s->created_at->diffForHumans() }}</small></div>
                    <a href="{{ route('admin.submissions.show', $s) }}" class="btn btn-outline btn-sm">Review</a>
                </div>
            @empty
                <p class="muted">Nothing waiting for review 🎉</p>
            @endforelse
        </div>

        <div class="card">
            <div class="card-head"><h3>Follow-ups due</h3><a href="{{ route('admin.followups') }}">All →</a></div>
            @forelse($dueFollowUps as $n)
                <div class="list-item">
                    <div><small class="badge {{ $n->follow_up_on->isPast() && !$n->follow_up_on->isToday() ? 'b-bad' : 'b-orange' }}">{{ $n->follow_up_on->format('d M') }}</small>
                        <span>{{ \Illuminate\Support\Str::limit($n->body, 60) }}</span></div>
                </div>
            @empty
                <p class="muted">No follow-ups in the next two days.</p>
            @endforelse
        </div>

        <div class="card">
            <div class="card-head"><h3>Most practised handwriting sheets</h3></div>
            @foreach($topSheets as $s)
                <div class="list-item"><span>{{ $s->title }}</span><span class="badge b-muted">{{ $s->practice_count }} times</span></div>
            @endforeach
        </div>
    </div>
</div>
@endsection
