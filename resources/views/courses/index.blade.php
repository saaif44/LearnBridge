@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / Courses</div>
        <h1>All Courses</h1>
        <p>Choose a course, read the details, and send an enrollment request. We will call you to complete the admission.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <form class="filter-bar" method="get">
            <input type="text" name="q" class="input" placeholder="Search by course or teacher name" value="{{ request('q') }}">
            <select name="mode" class="input" style="max-width:180px">
                <option value="">Any learning mode</option>
                @foreach(\App\Models\Course::MODES as $k => $v)
                    <option value="{{ $k }}" @selected(request('mode') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
            <button class="btn btn-navy">Search</button>
        </form>

        <div class="chips">
            <a href="{{ route('courses.index', request()->except('category', 'page')) }}" class="chip {{ request('category') ? '' : 'active' }}">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('courses.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
                   class="chip {{ request('category') === $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>

        @if($courses->count())
            <div class="grid grid-3">
                @foreach($courses as $course)
                    @include('partials.course-card')
                @endforeach
            </div>
            {{ $courses->links('partials.pagination') }}
        @else
            <div class="empty">No course matched your search. <a href="{{ route('courses.index') }}">Show all courses</a></div>
        @endif
    </div>
</section>
@endsection
