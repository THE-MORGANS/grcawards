@extends('contents.voter.events.layout')
@section('heading', 'Join the summit from anywhere')
@section('intro', 'The summit is fully virtual and advance registration is required. You will receive access instructions by email after your registration has been accepted.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Register</h2>
      <p>Registration includes:</p>
      <ul class="mw-list">
        <li>Access to the live virtual summit</li>
        <li>All keynote and plenary sessions</li>
        <li>Digital programme and approved summit materials</li>
        <li>The chance to submit questions through the moderated platform</li>
        <li>Certificate of participation, subject to attendance requirements</li>
        <li>Selected post-summit resources where available</li>
      </ul>
    </div>
    @include('contents.voter.events._form', ['type' => 'registration'])
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">Access and attendance rules</h2>
    <ul class="home-rows">
      @foreach([
        'Each registration is personal and may not be transferred without approval.',
        'The private joining link must not be shared.',
        'Please use the same name for registration and platform access.',
        'The Organising Committee may remove disruptive participants or anyone sharing harmful or inappropriate content.',
        'Recording by participants is prohibited unless written permission is provided.',
        'A certificate may require attendance for a defined proportion of the live programme.',
      ] as $rule)<li><span>{{ $rule }}</span></li>@endforeach
    </ul>
  </div>
</section>
@endsection
