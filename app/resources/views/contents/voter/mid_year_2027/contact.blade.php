@extends('contents.voter.events.layout')
@section('heading', 'Contact the summit team')
@section('intro', 'For registration, speaking, partnership, media and technical access enquiries.')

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

<section class="band cream" id="media">
  <div class="wrap home-split">
    <h2 class="sec-title">Media access</h2>
    <div class="mw-text">
      <p>Professional journalists, editors, broadcasters and recognised media organisations may request media access. Accreditation is limited and does not permit redistribution or commercial reuse of the live feed.</p>
      <p>Media partners may support pre-event coverage, interviews, live reporting and post-event analysis under an agreed partnership arrangement. Speaker interviews are subject to availability and consent.</p>
      <div class="cta-row">
        <a class="btn btn-crimson" href="{{ route('event.show', ['event' => $key, 'page' => 'contact', 'about' => 'Media access']) }}#form">Apply for media access</a>
        <a class="btn btn-ghost" href="{{ route('event.show', ['event' => $key, 'page' => 'contact', 'about' => 'Media kit']) }}#form">Request the media kit</a>
      </div>
    </div>
  </div>
</section>
@endsection
