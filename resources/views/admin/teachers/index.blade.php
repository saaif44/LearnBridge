@extends('admin.layout')

@section('title', 'Teachers')

@section('content')
<div class="page-title"><div><h1>Teacher Management</h1><p>Teachers are added automatically when they submit a course.</p></div></div>
<form class="filters" method="get"><input class="input" name="q" placeholder="Name or mobile" value="{{ request('q') }}"><button class="btn btn-navy">Search</button></form>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Name</th><th>Mobile</th><th>Email</th><th>Submissions</th><th>Published courses</th><th>Joined</th><th></th></tr></thead>
        <tbody>
        @forelse($teachers as $t)
            <tr>
                <td><b>{{ $t->name }}</b></td><td>{{ $t->phone }}</td><td>{{ $t->email ?: '—' }}</td>
                <td>{{ $t->submissions_count }}</td><td>{{ $t->courses_count }}</td>
                <td class="muted">{{ $t->created_at->format('d M Y') }}</td>
                <td class="actions"><a href="{{ route('admin.teachers.show', $t) }}" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">No teachers yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $teachers->links('partials.pagination') }}
@endsection
