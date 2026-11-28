@extends('admin.layout')

@section('title', 'Courses')

@section('content')
<div class="page-title">
    <div><h1>Course Management</h1><p>Create, edit, publish and feature courses.</p></div>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">+ Add course</a>
</div>

<form class="filters" method="get">
    <input class="input" name="q" placeholder="Search title" value="{{ request('q') }}">
    <select class="input" name="status">
        <option value="">All statuses</option>
        @foreach(\App\Models\Course::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
    </select>
    <button class="btn btn-navy">Filter</button>
</form>

<div class="table-wrap">
    <table class="table">
        <thead><tr><th></th><th>Title</th><th>Category</th><th>Instructor</th><th>Fee</th><th>Enrollments</th><th>Status</th><th>Featured</th><th></th></tr></thead>
        <tbody>
        @forelse($courses as $c)
            <tr>
                <td><img class="thumb" src="{{ $c->thumbnailUrl() }}" alt=""></td>
                <td><b>{{ $c->title }}</b>@if($c->teacher_id)<br><small class="badge b-orange">Teacher submitted</small>@endif</td>
                <td>{{ $c->category?->name ?? '—' }}</td>
                <td>{{ $c->instructor_name }}</td>
                <td>{{ $c->feeLabel() }}</td>
                <td><a href="{{ route('admin.enrollments.index', ['course_id' => $c->id]) }}">{{ $c->enrollments_count }}</a></td>
                <td>
                    <form method="post" action="{{ route('admin.courses.toggle-status', $c) }}">@csrf @method('PATCH')
                        <button class="badge {{ status_class($c->status) }}" style="border:0;cursor:pointer" title="Click to publish / unpublish">{{ \App\Models\Course::STATUSES[$c->status] }}</button>
                    </form>
                </td>
                <td>
                    <form method="post" action="{{ route('admin.courses.toggle-featured', $c) }}">@csrf @method('PATCH')
                        <button style="border:0;background:none;cursor:pointer;font-size:1.1rem" title="Toggle featured">{{ $c->is_featured ? '⭐' : '☆' }}</button>
                    </form>
                </td>
                <td class="actions">
                    @if($c->status === 'published')<a href="{{ route('courses.show', $c) }}" target="_blank" class="btn btn-outline btn-sm">View</a>@endif
                    <a href="{{ route('admin.courses.edit', $c) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form method="post" action="{{ route('admin.courses.destroy', $c) }}" onsubmit="return confirm('Delete this course and its enrollment requests?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="empty">No courses found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $courses->links('partials.pagination') }}
@endsection
