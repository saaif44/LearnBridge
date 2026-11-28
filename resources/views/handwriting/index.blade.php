@extends('layouts.app')

@section('title', 'Digital Handwriting Practice')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / Handwriting Practice</div>
        <h1>Digital Handwriting Practice</h1>
        <p>Pick a category, choose a sheet and start writing with your finger, stylus or mouse. Free, and no account needed.</p>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <form class="filter-bar" method="get">
            <strong style="align-self:center;color:var(--navy)">Find by age or class:</strong>
            <select class="input" name="class_level">
                <option value="">Any class</option>
                @foreach($classLevels as $c)<option @selected(request('class_level') === $c)>{{ $c }}</option>@endforeach
            </select>
            <select class="input" name="age_group">
                <option value="">Any age</option>
                @foreach($ageGroups as $a)<option @selected(request('age_group') === $a)>{{ $a }}</option>@endforeach
            </select>
            <select class="input" name="difficulty">
                <option value="">Any level</option>
                @foreach(\App\Models\PracticeSheet::DIFFICULTIES as $k => $v)<option value="{{ $k }}" @selected(request('difficulty') === $k)>{{ $v }}</option>@endforeach
            </select>
            <button class="btn btn-navy">Show sheets</button>
        </form>

        @if($filtering)
            <h3>Matching practice sheets ({{ $sheets->count() }})</h3>
            <div class="grid grid-2" style="margin-bottom:40px">
                @forelse($sheets as $s)
                    @include('handwriting._sheet', ['sheet' => $s])
                @empty
                    <div class="empty">No sheet for this filter yet.</div>
                @endforelse
            </div>
        @endif

        <div class="grid grid-3">
            @foreach($categories as $cat)
                <a href="{{ route('handwriting.category', $cat) }}" class="hw-cat">
                    <div class="hw-badge">{{ $cat->badge }}</div>
                    <div>
                        <h3>{{ $cat->name }}</h3>
                        <p>{{ $cat->description }}</p>
                        <span class="count">{{ $cat->sheets->count() }} practice sheets →</span>
                    </div>
                </a>
            @endforeach
            <a href="{{ route('handwriting.custom') }}" class="hw-cat" style="border-style:dashed">
                <div class="hw-badge" style="background:#7c3aed">✎</div>
                <div>
                    <h3>Custom Practice</h3>
                    <p>Type any letter, word or sentence and practise it right away.</p>
                    <span class="count">Make your own →</span>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection
