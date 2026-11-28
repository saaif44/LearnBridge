@extends('layouts.app')

@section('title', $category->name)

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('handwriting.index') }}">Handwriting Practice</a> / {{ $category->name }}</div>
        <h1>{{ $category->name }}</h1>
        <p>{{ $category->description }}</p>
    </div>
</section>
<section class="section-sm">
    <div class="container">
        <div class="grid grid-2">
            @forelse($sheets as $sheet)
                @include('handwriting._sheet')
            @empty
                <div class="empty">Sheets for this category are being prepared.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
