@extends('contents.voter.events.layout')
@section('heading', 'Your buyers are in this room')
@section('intro', 'This is a working conference for the people who select, implement and defend financial crime, GRC and cyber security systems.')

@section('body')
<section class="band white">
  <div class="wrap mw-lead">
    <p class="first">Delegates come to solve a problem, which makes them unusually receptive to people who can solve it.</p>
    <p>They are compliance officers, Money Laundering Reporting Officers, Chief Information Security Officers, technology risk and internal audit, and the supervisors who examine them.</p>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Ask for the partnership pack</h2>
      <p>Packages cover:</p>
      <ul class="mw-list">
        <li>Headline and track sponsorship</li>
        <li>Exhibition space</li>
        <li>Workshop hosting</li>
        <li>Delegate materials</li>
        <li>The networking reception</li>
      </ul>
      <p>Or email <a href="mailto:{{ $event['email'] }}">{{ $event['email'] }}</a>.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'partnership'])
  </div>
</section>
@endsection
