<!DOCTYPE html>
<html lang="en">

<head>
  @include('partials.voter.head')

  <link rel="stylesheet" href="{{ asset('assets/css/new_theme_design.css') }}?v=2">
</head>

<body>

  @include('partials.voter.preloader')
  @include('partials.voter.topbar_new_theme')

  <header class="page-hero">
    <div class="wrap">
      <div class="crumb"><a href="{{ route('landing.index') }}">Home</a> · @yield('crumb')</div>
      <h1>@yield('heading')</h1>
      <p>@yield('intro')</p>
    </div>
  </header>

  @yield('content')

  @include('partials.voter.footer_new_theme')

  @include('partials.voter.scripts')

</body>

</html>
