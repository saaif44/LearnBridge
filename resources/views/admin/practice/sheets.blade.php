@extends('admin.layout')

@section('title', 'Practice Sheets')

@section('content')
<div class="page-title">
    <div><h1>Handwriting Practice Sheets</h1><p>Each line of the practice text becomes one item the child practises.</p></div>
    <a href="{{ route('admin.practice-sheets.create') }}" class="btn btn-primary">+ New sheet</a>
</div>
<form class="filters" method="get">
    <select class="input" name="category" onchange="this.form.submit()"><option value="">All categories</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
</form>
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Title</th><th>Category</th><th>Type</th><th>Preview</th><th>Level</th><th>Practised</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($sheets as $s)
            <tr>
                <td><b>{{ $s->title }}</b></td>
                <td>{{ $s->category?->name }}</td>
                <td>{{ \App\Models\PracticeSheet::TYPES[$s->content_type] ?? $s->content_type }}</td>
                <td style="font-family:'Hind Siliguri','Nirmala UI',sans-serif">{{ \Illuminate\Support\Str::limit(implode(' ', $s->items()), 34) }}</td>
                <td>{{ ucfirst($s->difficulty) }}@if($s->class_level)<br><small class="muted">{{ $s->class_level }}</small>@endif</td>
                <td>{{ $s->practice_count }}</td>
                <td><span class="badge {{ $s->is_published ? 'b-done' : 'b-muted' }}">{{ $s->is_published ? 'Published' : 'Hidden' }}</span></td>
                <td class="actions">
                    @if($s->is_published)<a href="{{ route('handwriting.practice', $s) }}" target="_blank" class="btn btn-outline btn-sm">Try</a>@endif
                    <a href="{{ route('admin.practice-sheets.edit', $s) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form method="post" action="{{ route('admin.practice-sheets.destroy', $s) }}" onsubmit="return confirm('Delete this sheet?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="empty">No sheets yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $sheets->links('partials.pagination') }}
@endsection
