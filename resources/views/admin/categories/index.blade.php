@extends('admin.layout')

@section('title', 'Categories')

@section('content')
<div class="page-title"><div><h1>Course Categories</h1><p>Used for filtering on the courses page and in the teacher submission form.</p></div></div>
<div class="cols-2">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Name</th><th>Courses</th><th></th></tr></thead>
            <tbody>
            @foreach($categories as $c)
                <tr>
                    <td>
                        <form method="post" action="{{ route('admin.categories.update', $c) }}" style="display:flex;gap:6px">@csrf @method('PUT')
                            <input class="input" name="name" value="{{ $c->name }}"><button class="btn btn-outline btn-sm">Save</button>
                        </form>
                    </td>
                    <td>{{ $c->courses_count }}</td>
                    <td class="actions"><form method="post" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Remove category? Courses will stay but lose this category.')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <form method="post" action="{{ route('admin.categories.store') }}" class="card">
        @csrf
        <h3>Add category</h3>
        <div class="field"><input class="input" name="name" placeholder="e.g. Spoken English" required></div>
        <button class="btn btn-primary">Add</button>
    </form>
</div>
@endsection
