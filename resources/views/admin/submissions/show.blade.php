@extends('admin.layout')

@section('title', 'Review: ' . $submission->title)

@section('content')
<div class="page-title">
    <div><h1>Review submission</h1><p>Submitted {{ $submission->created_at->format('d M Y, h:i A') }} · <span class="badge {{ status_class($submission->status) }}">{{ $submission->statusLabel() }}</span></p></div>
    <a href="{{ route('admin.submissions.index') }}" class="btn btn-outline">← All submissions</a>
</div>
<div class="cols-2">
    <div>
        <form method="post" action="{{ route('admin.submissions.update', $submission) }}" class="card">
            @csrf @method('PUT')
            <h3>Course information <span class="muted" style="font-weight:400">(you can edit before publishing)</span></h3>
            <div class="field"><label>Title</label><input class="input" name="title" value="{{ old('title', $submission->title) }}"></div>
            <div class="row-2">
                <div class="field"><label>Category</label><select class="input" name="category_id"><option value="">—</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected($submission->category_id == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
                <div class="field"><label>Teaching method</label><select class="input" name="teaching_method">
                    @foreach(\App\Models\Course::MODES as $k => $v)<option value="{{ $k }}" @selected($submission->teaching_method === $k)>{{ $v }}</option>@endforeach</select></div>
            </div>
            <div class="field"><label>Description</label><textarea class="input" name="description" rows="7">{{ old('description', $submission->description) }}</textarea></div>
            <div class="row-3">
                <div class="field"><label>Duration</label><input class="input" name="duration" value="{{ $submission->duration }}"></div>
                <div class="field"><label>Classes</label><input class="input" type="number" name="classes_count" value="{{ $submission->classes_count }}"></div>
                <div class="field"><label>Fee (BDT)</label><input class="input" type="number" name="fee" value="{{ $submission->fee }}"></div>
            </div>
            @if($submission->additional_info)<div class="field"><label>Additional information from teacher</label><div class="note"><p>{{ $submission->additional_info }}</p></div></div>@endif
            @if($submission->thumbnail)<div class="field"><label>Thumbnail</label><img src="{{ asset($submission->thumbnail) }}" style="max-height:140px;border-radius:8px"></div>@endif
            <div class="field"><label>Review status</label><select class="input" name="status">
                @foreach(\App\Models\CourseSubmission::STATUSES as $k => $v)
                    @continue($k === 'published' && !$submission->course_id)
                    <option value="{{ $k }}" @selected($submission->status === $k)>{{ $v }}</option>
                @endforeach</select></div>
            <button class="btn btn-navy">Save changes</button>
        </form>
        @include('admin._notes', ['model' => $submission, 'type' => 'submission'])
    </div>
    <div>
        <div class="card">
            <h3>Publish</h3>
            @if($submission->course)
                <p>✅ Published as <a href="{{ route('admin.courses.edit', $submission->course) }}">{{ $submission->course->title }}</a></p>
                <a href="{{ route('courses.show', $submission->course) }}" target="_blank" class="btn btn-outline">View on website ↗</a>
            @else
                <p class="muted">Publishing creates the course on the website using the details on the left, linked to this teacher.</p>
                <form method="post" action="{{ route('admin.submissions.publish', $submission) }}" onsubmit="return confirm('Approve and publish this course on the website?')">
                    @csrf
                    <button class="btn btn-success" @disabled($submission->status === 'rejected')>✔ Approve &amp; Publish</button>
                </form>
                @if($submission->status === 'rejected')<p class="help">Rejected submissions cannot be published.</p>@endif
            @endif
        </div>
        <div class="card">
            <h3>Teacher</h3>
            <dl class="kv">
                <dt>Name</dt><dd><a href="{{ route('admin.teachers.show', $submission->teacher) }}">{{ $submission->teacher->name }}</a></dd>
                <dt>Mobile</dt><dd><a href="tel:{{ $submission->teacher->phone }}">{{ $submission->teacher->phone }}</a></dd>
                <dt>Email</dt><dd>{{ $submission->teacher->email ?: '—' }}</dd>
                <dt>Background</dt><dd>{{ $submission->teacher->background ?: '—' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
