@extends('admin.layout')

@section('title', $course->exists ? 'Edit course' : 'New course')

@section('content')
<div class="page-title">
    <div><h1>{{ $course->exists ? 'Edit course' : 'Add a new course' }}</h1>
        @if($course->exists)<p>Slug: /courses/{{ $course->slug }}</p>@endif</div>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline">← Back</a>
</div>

<div class="cols-2">
    <form method="post" enctype="multipart/form-data" class="card"
          action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
        @csrf
        @if($course->exists) @method('PUT') @endif
        <div class="field"><label>Course title *</label><input class="input" name="title" value="{{ old('title', $course->title) }}" required></div>
        <div class="row-2">
            <div class="field"><label>Category</label>
                <select class="input" name="category_id"><option value="">—</option>
                    @foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id', $course->category_id) == $cat->id)>{{ $cat->name }}</option>@endforeach
                </select></div>
            <div class="field"><label>Instructor name *</label><input class="input" name="instructor_name" value="{{ old('instructor_name', $course->instructor_name) }}" required></div>
        </div>
        <div class="field"><label>Short description * <span class="muted">(shown on course cards, max 300)</span></label><textarea class="input" name="short_description" maxlength="300" style="min-height:70px">{{ old('short_description', $course->short_description) }}</textarea></div>
        <div class="field"><label>Detailed description</label><textarea class="input" name="description" rows="8">{{ old('description', $course->description) }}</textarea></div>
        <div class="row-3">
            <div class="field"><label>Duration</label><input class="input" name="duration" placeholder="3 Months" value="{{ old('duration', $course->duration) }}"></div>
            <div class="field"><label>Number of classes</label><input class="input" type="number" name="classes_count" value="{{ old('classes_count', $course->classes_count) }}"></div>
            <div class="field"><label>Fee (BDT)</label><input class="input" type="number" name="fee" value="{{ old('fee', $course->fee) }}"><div class="help">Leave empty to show “Contact us”.</div></div>
        </div>
        <div class="field"><label>Class schedule <span class="muted">(optional)</span></label><input class="input" name="schedule" placeholder="Sat, Mon, Wed · 8:00 PM" value="{{ old('schedule', $course->schedule) }}"></div>
        <div class="row-3">
            <div class="field"><label>Learning mode</label>
                <select class="input" name="mode">@foreach(\App\Models\Course::MODES as $k => $v)<option value="{{ $k }}" @selected(old('mode', $course->mode) === $k)>{{ $v }}</option>@endforeach</select></div>
            <div class="field"><label>Status</label>
                <select class="input" name="status">@foreach(\App\Models\Course::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $course->status) === $k)>{{ $v }}</option>@endforeach</select></div>
            <div class="field"><label>&nbsp;</label><label class="check"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $course->is_featured))> Featured on home page</label></div>
        </div>
        <div class="field"><label>Thumbnail <span class="muted">(JPG/PNG/WebP, max 2 MB)</span></label>
            @if($course->thumbnail)<img src="{{ $course->thumbnailUrl() }}" style="height:90px;border-radius:8px;margin-bottom:8px">@endif
            <input class="input" type="file" name="thumbnail" accept="image/*"></div>
        <button class="btn btn-primary">{{ $course->exists ? 'Save changes' : 'Create course' }}</button>
    </form>

    <div>
        @if($course->exists)
            <div class="card">
                <div class="card-head"><h3>Recent enrollment requests</h3><a href="{{ route('admin.enrollments.index', ['course_id' => $course->id]) }}">All →</a></div>
                @forelse($course->enrollments as $e)
                    <div class="list-item"><a href="{{ route('admin.enrollments.show', $e) }}">{{ $e->student_name }}</a><span class="badge {{ status_class($e->status) }}">{{ $e->statusLabel() }}</span></div>
                @empty
                    <p class="muted">No requests yet.</p>
                @endforelse
            </div>
            @if($course->teacher)
                <div class="card"><h3>Submitted by teacher</h3><a href="{{ route('admin.teachers.show', $course->teacher) }}">{{ $course->teacher->name }}</a><br><span class="muted">{{ $course->teacher->phone }}</span></div>
            @endif
        @else
            <div class="card"><h3>Tips</h3><p class="muted">Only <b>Published</b> courses are visible on the website. Save as <b>Draft</b> while you are still writing.</p></div>
        @endif
    </div>
</div>
@endsection
