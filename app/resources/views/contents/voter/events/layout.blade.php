@extends('layouts.page')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/events.css') }}?v=2">
@endsection

@section('crumb')
@if($page === 'home') {{ $event['label'] }} @else <a href="{{ route('event.show', $key) }}">{{ $event['label'] }}</a> · {{ $event['pages'][$page][0] }} @endif
@endsection

@section('content')
<nav class="mw-tabs" aria-label="{{ $event['label'] }}">
  <div class="wrap">
    @foreach($event['pages'] as $tab => $details)
    <a href="{{ $tab === 'home' ? route('event.show', $key) : route('event.show', [$key, $tab]) }}" @if($tab === $page) class="on" aria-current="page" @endif>{{ $details[0] }}</a>
    @endforeach
  </div>
</nav>

@yield('body')

<section class="band navy mw-end">
  <div class="wrap">
    <div>
      <h2 class="sec-title">{{ $event['end_title'] }}</h2>
      <p class="sec-intro">{{ $event['end_text'] }}<br>
        <a href="mailto:{{ $event['email'] }}">{{ $event['email'] }}</a></p>
    </div>
    <div class="cta-row">
      @foreach($event['actions'] as $target => $action)
      @if($page !== $target)<a class="btn {{ $loop->first ? 'btn-gold' : 'btn-ghost' }}" href="{{ route('event.show', [$key, $target]) }}">{{ $action }}</a>@endif
      @endforeach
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
