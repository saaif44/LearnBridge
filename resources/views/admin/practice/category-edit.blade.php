@extends('admin.layout')

@section('title', 'Edit category')

@section('content')
<div class="page-title"><h1>Edit practice category</h1><a href="{{ route('admin.practice-categories.index') }}" class="btn btn-outline">← Back</a></div>
<form method="post" action="{{ route('admin.practice-categories.update', $category) }}" class="card" style="max-width:640px">
    @csrf @method('PUT')
    @include('admin.practice._category-fields')
    <button class="btn btn-primary">Save</button>
</form>
@endsection
