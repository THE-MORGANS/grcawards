<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin sign in | GRC &amp; Financial Crime Prevention Awards</title>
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
        <p class="lg-line">Governance, risk, compliance and financial crime prevention.</p>
        <p class="lg-org">Organised by The Morgans Consortium</p>
    </aside>

    <main class="lg-main">
        <form method="POST" action="{{ route('admin.loginn') }}" class="lg-form">
            @csrf
            <h1>Sign in</h1>
            <p class="lg-sub">For awards administrators and judges.</p>

            @if($errors->any())
            <p class="lg-err" role="alert">{{ $errors->first() }}</p>
            @endif

            <label for="email">Email address</label>
            <input name="email" value="{{ old('email') }}" type="email" id="email" required autocomplete="username" {{ old('email') ? '' : 'autofocus' }}>

            <label for="password">Password</label>
            <div class="lg-pass">
                <input type="password" id="password" name="password" required autocomplete="current-password">
                <button type="button" id="show-password" aria-controls="password" aria-pressed="false">Show</button>
            </div>

            <div class="lg-decl">
                <h2>Judge’s declaration</h2>
                <p>By signing in, you confirm you have no personal, professional or commercial relationship with any
                    nominee in the categories you are assessing. All scores must be submitted independently,
                    confidentially and without bias, in line with the Awards' published judging criteria — any conflict
                    of interest must be declared and the affected category recused.</p>
                <label class="lg-check"><input type="checkbox" required> I have read and agree to the above.</label>
            </div>

            <button class="lg-btn" type="submit" data-loading="Signing in…">Sign in</button>
        </form>
    </main>

    <script>
        (function () {
            var b = document.getElementById('show-password'), p = document.getElementById('password');
            b.addEventListener('click', function () {
                var show = p.type === 'password';
                p.type = show ? 'text' : 'password';
                b.textContent = show ? 'Hide' : 'Show';
                b.setAttribute('aria-pressed', show);
            });
        })();
    </script>
    <script src="{{ asset('assets/js/loading.js') }}?v=1" defer></script>
</body>

</html>
