@extends('admin.layout')

@section('title', 'Promotion Requests')

@section('content')
<div class="page-title"><div><h1>Marketing &amp; Promotion Requests</h1><p>Teachers asking LearnBridge to promote their published course.</p></div></div>
<div class="tabs">
    <a href="{{ route('admin.promotions.index') }}" class="{{ request('status') ? '' : 'on' }}">All<span>{{ $counts->sum() }}</span></a>
    @foreach(\App\Models\PromotionRequest::STATUSES as $k => $v)
        <a href="{{ route('admin.promotions.index', ['status' => $k]) }}" class="{{ request('status') === $k ? 'on' : '' }}">{{ $v }}<span>{{ $counts[$k] ?? 0 }}</span></a>
    @endforeach
</div>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Teacher</th><th>Mobile</th><th>Course</th><th>Objective</th><th>Budget</th><th>Date</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($promotions as $p)
            <tr>
                <td><b>{{ $p->teacher_name }}</b></td><td>{{ $p->phone }}</td>
                <td>{{ \Illuminate\Support\Str::limit($p->course?->title, 28) }}</td>
                <td>{{ $p->objective ?: '—' }}</td><td>{{ $p->budget ?: '—' }}</td>
                <td class="muted">{{ $p->created_at->format('d M Y') }}</td>
                <td><span class="badge {{ status_class($p->status) }}">{{ $p->statusLabel() }}</span></td>
                <td class="actions"><a href="{{ route('admin.promotions.show', $p) }}" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">No promotion requests.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $promotions->links('partials.pagination') }}
@endsection
