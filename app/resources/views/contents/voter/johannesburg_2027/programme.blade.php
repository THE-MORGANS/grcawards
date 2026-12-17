@extends('contents.voter.events.layout')
@section('heading', 'Programme')
@section('intro', 'Seven themes across two days. Every session is built around a question somebody has to go back to the office and act on.')

@section('body')
<section class="band white">
  <div class="wrap">
    <h2 class="sec-title">The seven themes</h2>
    <ol class="ev-themes">
      @foreach($event['themes'] as $title => $text)
      <li><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
      @endforeach
    </ol>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">Speakers</h2>
    <div class="mw-text">
      <p>We are building a programme around people who did the work rather than people who comment on it: supervisors, financial intelligence staff, prosecutors, CISOs who have been examined, and the heads of financial crime inside institutions that went through it. Speakers will be announced in 2027.</p>
      <p>Interested in speaking? Tell us what you would say and why it has not been said already.</p>
      <div class="cta-row"><a class="btn btn-crimson" href="{{ route('event.show', ['event' => $key, 'page' => 'contact', 'about' => 'Proposing a session']) }}#form">Propose a session</a></div>
    </div>
  </div>
</section>
@endsection
