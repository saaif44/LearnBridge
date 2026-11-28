<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · LearnBridge Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=1.2">
</head>
<body>
@php
    $badge = [
        'enrollments' => \App\Models\Enrollment::where('status', 'new_lead')->count(),
        'submissions' => \App\Models\CourseSubmission::where('status', 'pending_review')->count(),
        'promotions' => \App\Models\PromotionRequest::where('status', 'new_request')->count(),
        'messages' => \App\Models\ContactMessage::where('is_read', false)->count(),
    ];
    $unread = auth()->user()->unreadNotifications()->count();
    $nav = fn ($pattern) => request()->routeIs($pattern) ? 'active' : '';
@endphp
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <img src="{{ asset('images/logo-mark.png') }}" alt="">
            <b>Learn<span>Bridge</span></b>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="{{ $nav('admin.dashboard') }}">📊 Dashboard</a>

        <div class="group">Courses</div>
        <a href="{{ route('admin.courses.index') }}" class="{{ $nav('admin.courses.*') }}">📚 Course Management</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ $nav('admin.categories.*') }}">🏷 Categories</a>

        <div class="group">Leads</div>
        <a href="{{ route('admin.enrollments.index') }}" class="{{ $nav('admin.enrollments.*') }}">🧑‍🎓 Enrollments @if($badge['enrollments'])<span class="count">{{ $badge['enrollments'] }}</span>@endif</a>
        <a href="{{ route('admin.followups') }}" class="{{ $nav('admin.followups') }}">📅 Follow-ups &amp; Notes</a>
        <a href="{{ route('admin.messages.index') }}" class="{{ $nav('admin.messages.*') }}">💬 Contact Messages @if($badge['messages'])<span class="count">{{ $badge['messages'] }}</span>@endif</a>

        <div class="group">Teachers</div>
        <a href="{{ route('admin.teachers.index') }}" class="{{ $nav('admin.teachers.*') }}">👩‍🏫 Teachers</a>
        <a href="{{ route('admin.submissions.index') }}" class="{{ $nav('admin.submissions.*') }}">📥 Course Submissions @if($badge['submissions'])<span class="count">{{ $badge['submissions'] }}</span>@endif</a>
        <a href="{{ route('admin.promotions.index') }}" class="{{ $nav('admin.promotions.*') }}">📣 Promotion Requests @if($badge['promotions'])<span class="count">{{ $badge['promotions'] }}</span>@endif</a>

        <div class="group">Handwriting</div>
        <a href="{{ route('admin.practice-sheets.index') }}" class="{{ $nav('admin.practice-sheets.*') }}">✍ Practice Sheets</a>
        <a href="{{ route('admin.practice-categories.index') }}" class="{{ $nav('admin.practice-categories.*') }}">🗂 Practice Categories</a>

        <div class="group">Website</div>
        <a href="{{ route('admin.content.edit') }}" class="{{ $nav('admin.content.*') }}">🖊 Website Content</a>
        <a href="{{ route('admin.notifications.index') }}" class="{{ $nav('admin.notifications.*') }}">🔔 Notifications @if($unread)<span class="count">{{ $unread }}</span>@endif</a>
        <a href="{{ route('admin.settings.edit') }}" class="{{ $nav('admin.settings.*') }}">⚙ System Settings</a>
        <a href="{{ route('home') }}" target="_blank">🌐 View Website ↗</a>
    </aside>

    <div class="main">
        <div class="topnav">
            <button class="menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <span class="muted hide-sm">{{ now()->format('l, d F Y') }}</span>
            <div class="right">
                <a href="{{ route('admin.notifications.index') }}" class="bell" title="Notifications">🔔 @if($unread)<span class="dot">{{ $unread }}</span>@endif</a>
                <span class="hide-sm"><b>{{ auth()->user()->name }}</b> <span class="muted">· {{ ucfirst(auth()->user()->role) }}</span></span>
                <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-outline btn-sm">Logout</button></form>
            </div>
        </div>
        <div class="content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
