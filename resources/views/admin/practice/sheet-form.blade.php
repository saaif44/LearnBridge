@extends('admin.layout')

@section('title', $sheet->exists ? 'Edit sheet' : 'New sheet')

@section('content')
<div class="page-title"><h1>{{ $sheet->exists ? 'Edit practice sheet' : 'Create practice sheet' }}</h1><a href="{{ route('admin.practice-sheets.index') }}" class="btn btn-outline">← Back</a></div>
<div class="cols-2">
    <form method="post" class="card" action="{{ $sheet->exists ? route('admin.practice-sheets.update', $sheet) : route('admin.practice-sheets.store') }}">
        @csrf
        @if($sheet->exists) @method('PUT') @endif
        <div class="row-2">
            <div class="field"><label>Title</label><input class="input" name="title" value="{{ old('title', $sheet->title) }}" required></div>
            <div class="field"><label>Category</label><select class="input" name="practice_category_id">
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('practice_category_id', $sheet->practice_category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        </div>
        <div class="row-3">
            <div class="field"><label>Language</label><select class="input" name="language">
                <option value="bn" @selected(old('language', $sheet->language) === 'bn')>Bangla</option>
                <option value="en" @selected(old('language', $sheet->language) === 'en')>English</option></select></div>
            <div class="field"><label>Content type</label><select class="input" name="content_type">
                @foreach(\App\Models\PracticeSheet::TYPES as $k => $v)<option value="{{ $k }}" @selected(old('content_type', $sheet->content_type) === $k)>{{ $v }}</option>@endforeach</select>
                <div class="help">Letters/numbers use boxes, words/sentences use full lines.</div></div>
            <div class="field"><label>Difficulty</label><select class="input" name="difficulty">
                @foreach(\App\Models\PracticeSheet::DIFFICULTIES as $k => $v)<option value="{{ $k }}" @selected(old('difficulty', $sheet->difficulty) === $k)>{{ $v }}</option>@endforeach</select></div>
        </div>
        <div class="field"><label>Practice text <span class="muted">(one item per line)</span></label>
            <textarea class="input" name="practice_text" rows="7" style="font-family:'Hind Siliguri','Nirmala UI',sans-serif;font-size:1.1rem">{{ old('practice_text', $sheet->practice_text) }}</textarea></div>
        <div class="field"><label>Tracing text <span class="muted">(optional – if different from the practice text)</span></label>
            <textarea class="input" name="tracing_text" rows="3">{{ old('tracing_text', $sheet->tracing_text) }}</textarea></div>
        <div class="field"><label>Instructions for the student</label><input class="input" name="instructions" value="{{ old('instructions', $sheet->instructions) }}"></div>
        <div class="row-3">
            <div class="field"><label>Age group</label><input class="input" name="age_group" placeholder="4-6 years" value="{{ old('age_group', $sheet->age_group) }}"></div>
            <div class="field"><label>Class</label><input class="input" name="class_level" placeholder="Class 1" value="{{ old('class_level', $sheet->class_level) }}"></div>
            <div class="field"><label>Order</label><input class="input" type="number" name="sort_order" value="{{ old('sort_order', $sheet->sort_order ?? 0) }}"></div>
        </div>
        <label class="check" style="margin-bottom:16px"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $sheet->is_published))> Published (visible on the website)</label>
        <button class="btn btn-primary">{{ $sheet->exists ? 'Save sheet' : 'Create sheet' }}</button>
    </form>
    <div class="card">
        <h3>How sheets work</h3>
        <p class="muted">Write each letter, word or sentence on its own line. On the website the student can move between items, and use three modes:</p>
        <ul class="muted"><li><b>Trace</b> – faded text to write over, with an accuracy score</li><li><b>Copy</b> – text shown above, student writes below</li><li><b>Free</b> – only the writing lines</li></ul>
        @if($sheet->exists && $sheet->is_published)<a href="{{ route('handwriting.practice', $sheet) }}" target="_blank" class="btn btn-outline">Open on website ↗</a>@endif
    </div>
</div>
@endsection
