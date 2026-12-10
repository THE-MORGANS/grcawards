<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Lusaka Summit sign in | GRC &amp; Financial Crime Prevention Awards</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin_login.css') }}?v=1">
</head>

<body>
    <aside class="lg-side">
        <a href="{{ route('landing.index') }}" class="lg-brand">
            <img src="{{ asset('assets/images/grclogo.png') }}" alt="" width="72" height="72">
            <span>GRC &amp; Financial Crime<br>Prevention Awards &amp; Summit</span>
        </a>
        <p class="lg-line">Lusaka Summit 2026</p>
        <p class="lg-org">Registrations and attendance</p>
    </aside>

    <main class="lg-main">
        <form method="POST" action="{{ route('lusaka.admin.login.post') }}" class="lg-form">
            @csrf
            <h1>Sign in</h1>
            <p class="lg-sub">Lusaka Summit registrations.</p>

            @if($errors->any() || session('error'))
            <p class="lg-err" role="alert">{{ $errors->first() ?: session('error') }}</p>
            @endif
            @if(session('success'))
            <p class="lg-ok" role="status">{{ session('success') }}</p>
            @endif

            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>

            <label for="password">Password</label>
            <div class="lg-pass"><input type="password" id="password" name="password" required autocomplete="current-password"></div>

            <button class="lg-btn" type="submit" data-loading="Signing in…">Sign in</button>
        </form>
    </main>
    <script src="{{ asset('assets/js/loading.js') }}?v=1" defer></script>
</body>

</html>
