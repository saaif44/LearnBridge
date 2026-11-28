@extends('admin.layout')

@section('title', $teacher->name)

@section('content')
<div class="page-title"><div><h1>{{ $teacher->name }}</h1><p>Teacher since {{ $teacher->created_at->format('d M Y') }}</p></div><a href="{{ route('admin.teachers.index') }}" class="btn btn-outline">← Teachers</a></div>
<div class="cols-2">
    <div>
        <form method="post" action="{{ route('admin.teachers.update', $teacher) }}" class="card">
            @csrf @method('PUT')
            <h3>Teacher information</h3>
            <div class="row-2">
                <div class="field"><label>Name</label><input class="input" name="name" value="{{ $teacher->name }}"></div>
                <div class="field"><label>Mobile</label><input class="input" name="phone" value="{{ $teacher->phone }}"></div>
            </div>
            <div class="field"><label>Email</label><input class="input" name="email" value="{{ $teacher->email }}"></div>
            <div class="field"><label>Professional background</label><textarea class="input" name="background">{{ $teacher->background }}</textarea></div>
            <button class="btn btn-primary">Save</button>
        </form>
        @include('admin._notes', ['model' => $teacher, 'type' => 'teacher'])
    </div>
    <div>
        <div class="card"><h3>Submissions</h3>
            @forelse($teacher->submissions as $s)
                <div class="list-item"><a href="{{ route('admin.submissions.show', $s) }}">{{ $s->title }}</a><span class="badge {{ status_class($s->status) }}">{{ $s->statusLabel() }}</span></div>
            @empty <p class="muted">None.</p> @endforelse
        </div>
        <div class="card"><h3>Published courses</h3>
            @forelse($teacher->courses as $c)
                <div class="list-item"><a href="{{ route('admin.courses.edit', $c) }}">{{ $c->title }}</a><span class="badge {{ status_class($c->status) }}">{{ ucfirst($c->status) }}</span></div>
            @empty <p class="muted">None yet.</p> @endforelse
        </div>
    </div>
</div>
@endsection
