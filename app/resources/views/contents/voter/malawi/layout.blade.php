@extends('layouts.page')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/malawi_2027.css') }}?v=2">
@endsection

@section('crumb')
@if($page === 'home') Malawi 2027 @else <a href="{{ route('malawi.show') }}">Malawi 2027</a> · {{ $event['pages'][$page][0] }} @endif
@endsection

@section('content')
<nav class="mw-tabs" aria-label="Malawi 2027 conference">
  <div class="wrap">
    @foreach($event['pages'] as $key => $details)
    <a href="{{ $key === 'home' ? route('malawi.show') : route('malawi.show', $key) }}" @if($key === $page) class="on" aria-current="page" @endif>{{ $details[0] }}</a>
    @endforeach
  </div>
</nav>

@yield('body')

<section class="band navy mw-end">
  <div class="wrap">
    <div>
      <h2 class="sec-title">Friday, 20 August 2027, Lilongwe</h2>
      <p class="sec-intro">{{ $event['name'] }}, an initiative of THE MORGANS.<br>
        <a href="mailto:{{ $event['email'] }}">{{ $event['email'] }}</a></p>
    </div>
    <div class="cta-row">
      @if($page !== 'attend')<a class="btn btn-gold" href="{{ route('malawi.show', 'attend') }}">Book your pass</a>@endif
      @if($page !== 'sponsor')<a class="btn btn-ghost" href="{{ route('malawi.show', 'sponsor') }}">Become a sponsor</a>@endif
      @if($page !== 'exhibit')<a class="btn btn-ghost" href="{{ route('malawi.show', 'exhibit') }}">Exhibit</a>@endif
    </div>
  </div>
</section>
<script>
  // On a phone the tabs scroll sideways: start with the current one in view.
  (function () {
    var on = document.querySelector('.mw-tabs .on');
    if (on) on.parentNode.scrollLeft = on.offsetLeft - 24;
  })();
</script>
@endsection
