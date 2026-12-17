@extends('contents.voter.events.layout')
@section('heading', 'Contact the organisers')
@section('intro', 'For registration, session proposals, partnership, visas and media enquiries.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Send us a message</h2>
      <p>Or email <a href="mailto:{{ $event['email'] }}">{{ $event['email'] }}</a>.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'contact', 'preset' => ['about' => request()->query('about')]])
  </div>
</section>
@endsection
