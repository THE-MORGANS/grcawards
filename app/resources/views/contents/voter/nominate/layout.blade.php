<!DOCTYPE html>
<html lang="en">

<head>
  @isset($private)
    <meta name="referrer" content="no-referrer">
    <meta name="robots" content="noindex">
  @endisset
  @include('partials.voter.head')

  <link rel="stylesheet" href="{{ asset('assets/css/new_theme_design.css') }}?v=2">
  <link rel="stylesheet" href="{{ asset('assets/css/categories_new_theme.css') }}?v=2">
  <link rel="stylesheet" href="{{ asset('assets/css/nominate_new_theme.css') }}?v=2">
</head>

<body>

  @include('partials.voter.preloader')
  @include('partials.voter.topbar_new_theme')

  <header class="page-hero">
    <div class="wrap">
      <div class="crumb">
        <a href="{{ route('landing.index') }}">Home</a> · <a href="{{ route('nominate.region') }}">Nominate</a>
        @isset($region)
          · <a href="{{ route('nominate.category', $region['key']) }}">{{ $region['label'] }}</a>
        @endisset
        @isset($category)
          · <a href="{{ route('nominate.award', [$region['key'], $category->hashid]) }}">{{ $category->name }}</a>
        @endisset
      </div>
      <h1>@yield('heading')</h1>
      <p>@yield('intro')</p>
    </div>
  </header>

  <section class="band white">
    <div class="wrap">
      @isset($step)
      <ol class="nm-steps">
        @foreach(['Region', 'Category', 'Award', 'Nomination'] as $label)
          <li class="{{ $loop->iteration === $step ? 'active' : ($loop->iteration < $step ? 'done' : '') }}"
            @if($loop->iteration === $step) aria-current="step" @endif>
            <span class="nm-step-num">{{ $loop->iteration }}</span>{{ $label }}
          </li>
        @endforeach
      </ol>
      @endisset

      @yield('content')
    </div>
  </section>

  @include('partials.voter.footer_new_theme')

  {{-- Includes the Facebook pixel, which would send Facebook the private link. --}}
  @empty($private)
    @include('partials.voter.scripts')
  @endempty

</body>

</html>
