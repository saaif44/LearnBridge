@extends('layouts.app')

@section('title', 'Promote Your Course')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('teach') }}">Teach With Us</a> / Promote</div>
        <h1>Promote your published course</h1>
        <p>Enter the mobile number you used when submitting your course to find it.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container" style="max-width:760px">
        <form class="filter-bar" method="get">
            <input class="input" name="phone" type="tel" placeholder="01XXXXXXXXX" value="{{ request('phone') }}">
            <button class="btn btn-navy">Find my courses</button>
        </form>

        @if(request()->filled('phone'))
            @forelse($courses as $c)
                <div class="sheet-item" style="margin-bottom:10px">
                    <div><b style="color:var(--navy)">{{ $c->title }}</b><br><small class="muted">{{ $c->duration }} · {{ $c->classes_count }} classes</small></div>
                    <a href="{{ route('promote.create', $c) }}" class="btn btn-primary btn-sm">Promote This Course</a>
                </div>
            @empty
                <div class="empty">No published course found for this number. If your course is still under review, our team will contact you soon.</div>
            @endforelse
        @endif
    </div>
</section>
@endsection
