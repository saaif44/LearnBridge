@extends('admin.layout')

@section('title', 'Practice Categories')

@section('content')
<div class="page-title"><div><h1>Handwriting Practice Categories</h1><p>Groups shown on the handwriting practice page.</p></div></div>
<div class="cols-2">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Badge</th><th>Name</th><th>Language</th><th>Sheets</th><th>Order</th><th></th></tr></thead>
            <tbody>
            @foreach($categories as $c)
                <tr>
                    <td style="font-size:1.3rem;font-weight:700;color:var(--navy)">{{ $c->badge }}</td>
                    <td><b>{{ $c->name }}</b><br><small class="muted">{{ $c->description }}</small></td>
                    <td>{{ strtoupper($c->language) }}</td>
                    <td><a href="{{ route('admin.practice-sheets.index', ['category' => $c->id]) }}">{{ $c->sheets_count }}</a></td>
                    <td>{{ $c->sort_order }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.practice-categories.edit', $c) }}" class="btn btn-outline btn-sm">Edit</a>
                        <form method="post" action="{{ route('admin.practice-categories.destroy', $c) }}" onsubmit="return confirm('Delete this category AND all its sheets?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <form method="post" action="{{ route('admin.practice-categories.store') }}" class="card">
        @csrf
        <h3>Add category</h3>
        @include('admin.practice._category-fields', ['category' => new \App\Models\PracticeCategory(['language' => 'bn'])])
        <button class="btn btn-primary">Add category</button>
    </form>
</div>
@endsection
