<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LearnBridge') | Bridging Knowledge to Success</title>
    <meta name="description" content="@yield('description', 'LearnBridge - online courses from dedicated teachers and free digital handwriting practice in Bangla and English.')">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=1.2">
    @stack('styles')
</head>
<body>
    <div class="topbar">
        <div class="container">
            <span class="hide-sm">📞 {{ setting('contact_phone', '+880 1700-000000') }} &nbsp;·&nbsp; ✉ {{ setting('contact_email', 'hello@learnbridge.com.bd') }}</span>
            <span>Free handwriting practice for every child — <a href="{{ route('handwriting.index') }}">Try now →</a></span>
        </div>
    </div>

    <header class="site-header">
        <div class="container">
            <a href="{{ route('home') }}" class="brand" aria-label="LearnBridge home">
                <img src="{{ asset('images/logo-mark.png') }}" alt="">
                <span class="brand-text">Learn<span>Bridge</span><small>BRIDGING KNOWLEDGE TO SUCCESS</small></span>
            </a>
            <button class="nav-toggle" aria-label="Open menu" onclick="document.querySelector('.main-nav').classList.toggle('open')">☰</button>
            <nav class="main-nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
                <a href="{{ route('handwriting.index') }}" class="{{ request()->routeIs('handwriting.*') ? 'active' : '' }}">Handwriting Practice</a>
                <a href="{{ route('teach') }}" class="{{ request()->routeIs('teach*') || request()->routeIs('promote.*') ? 'active' : '' }}">Teach With Us</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                <a href="{{ route('courses.index') }}" class="btn btn-primary btn-sm">Enroll Now</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="cols">
                <div>
                    <div class="brand" style="margin-bottom:14px">
                        <img src="{{ asset('images/logo-mark.png') }}" alt="" style="height:38px;background:#fff;border-radius:8px;padding:3px">
                        <span class="brand-text">Learn<span>Bridge</span></span>
                    </div>
                    <p>{{ \Illuminate\Support\Str::limit(setting('about_text', 'LearnBridge connects students with dedicated teachers and gives every child a free place to practise handwriting.'), 150) }}</p>
                    @if(setting('facebook_url'))
                        <a href="{{ setting('facebook_url') }}" target="_blank" rel="noopener">Facebook Page →</a>
                    @endif
                </div>
                <div>
                    <h4>Courses</h4>
                    @foreach(\App\Models\Category::whereHas('courses', fn($q) => $q->published())->orderBy('name')->take(5)->get() as $cat)
                        <a href="{{ route('courses.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a>
                    @endforeach
                    <a href="{{ route('courses.index') }}">All courses</a>
                </div>
                <div>
                    <h4>Explore</h4>
                    <a href="{{ route('handwriting.index') }}">Handwriting Practice</a>
                    <a href="{{ route('teach') }}">Teach With LearnBridge</a>
                    <a href="{{ route('teach.create') }}">Publish Your Course</a>
                    <a href="{{ route('teach.promote') }}">Promote Your Course</a>
                    <a href="{{ route('about') }}">About Us</a>
                </div>
                <div>
                    <h4>Contact</h4>
                    <p style="margin:0 0 6px">📍 {{ setting('contact_address', 'Shantinagar, Dhaka-1217') }}</p>
                    <p style="margin:0 0 6px">📞 {{ setting('contact_phone', '+880 1700-000000') }}</p>
                    <p style="margin:0 0 6px">✉ {{ setting('contact_email', 'hello@learnbridge.com.bd') }}</p>
                    <p style="margin:0">🕘 {{ setting('office_hours', 'Sat – Thu, 10am – 8pm') }}</p>
                </div>
            </div>
            <div class="footer-bottom">
                <span>© {{ date('Y') }} LearnBridge. All rights reserved.</span>
                <span><a href="{{ route('privacy') }}">Privacy Policy</a><a href="{{ route('terms') }}">Terms &amp; Conditions</a></span>
            </div>
        </div>
    </footer>

    <script>
        // stamp every public form with the time it was opened (used by the spam filter)
        document.querySelectorAll('form[data-guard]').forEach(function (f) {
            var t = document.createElement('input');
            t.type = 'hidden'; t.name = '_ts'; t.value = Math.floor(Date.now() / 1000);
            f.appendChild(t);
        });
    </script>
    @stack('scripts')
</body>
</html>
