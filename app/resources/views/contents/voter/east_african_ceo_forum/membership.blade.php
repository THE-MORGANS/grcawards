@extends('contents.voter.events.layout')
@section('heading', 'Founding membership')
@section('intro', 'Help shape the Forum from the beginning. We are inviting expressions of interest from business leaders and organisations wishing to join the founding network.')

@section('body')
<section class="band white">
  <div class="wrap mw-pair">
    <div class="mw-text">
      <h2 class="sec-title">What founding members do</h2>
      <p>Founding members will help identify the priorities the Forum should address and contribute to its development as a useful regional business platform.</p>
      <p>Membership categories, fees and the activity calendar will be published before paid enrolment begins. Event tickets, exhibition space and award participation will be governed by their respective terms.</p>
      <div class="cta-row"><a class="btn btn-crimson" href="{{ route('event.show', ['event' => $key, 'page' => 'register', 'for' => 'Join the founding membership network']) }}#form">Express interest in membership</a></div>
    </div>
    <div>
      <h2 class="sec-title">Membership benefits</h2>
      <ul class="mw-list">
        <li>Invitations to selected CEO roundtables and member discussions</li>
        <li>Opportunities for facilitated business introductions</li>
        <li>Access to selected member briefings and market conversations</li>
        <li>Opportunities to contribute expertise and propose discussion topics</li>
        <li>Preferential booking terms for selected activities, where offered</li>
        <li>Founding member recognition, subject to consent and membership terms</li>
      </ul>
    </div>
  </div>
</section>
@endsection
