<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · LearnBridge</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login-page">
    <form class="login-box" method="post" action="{{ route('admin.login') }}">
        @csrf
        <img src="{{ asset('images/logo.png') }}" alt="LearnBridge">
        <h2 style="text-align:center;margin-bottom:4px">Admin Dashboard</h2>
        <p class="muted" style="text-align:center;margin-top:0">Authorised team members only</p>
        @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @error('email')<div class="alert alert-error">{{ $message }}</div>@enderror
        <div class="field"><label>Email</label><input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
        <div class="field"><label>Password</label><input class="input" type="password" name="password" required></div>
        <label class="check" style="margin-bottom:16px"><input type="checkbox" name="remember"> Keep me signed in</label>
        <button class="btn btn-navy" style="width:100%;justify-content:center;padding:11px">Sign in</button>
        <p style="text-align:center;margin:16px 0 0"><a href="{{ route('home') }}">← Back to website</a></p>
    </form>
</div>
</body>
</html>
