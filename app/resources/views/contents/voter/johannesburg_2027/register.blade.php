@extends('contents.voter.events.layout')
@section('heading', 'Register for Johannesburg')
@section('intro', 'Two days in Sandton, 27–28 July 2027. Letters of invitation are issued for visa applications.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Send your request</h2>
      <p>No payment is taken on this page. We will email you the rates and how to complete your booking. There will be rates for early booking, for groups of five or more, and for verified public sector and regulator staff.</p>
      <h3>What registration includes</h3>
      <ul class="mw-list">
        <li>Both conference days and all sessions</li>
        <li>Lunch and refreshments</li>
        <li>The networking reception on the evening of day one</li>
      </ul>
      <p>It does not include accommodation or travel.</p>
      <h3>Coming from outside South Africa?</h3>
      <p>Check whether you need a visa as early as you can. See <a href="{{ route('event.show', [$key, 'travel']) }}">visas and travel</a>.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'registration'])
  </div>
</section>
@endsection
