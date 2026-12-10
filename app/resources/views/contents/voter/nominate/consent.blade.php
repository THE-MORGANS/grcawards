@extends('contents.voter.nominate.layout')

@section('title', 'Confirm nomination')
@section('heading', 'Your nomination')
@section('intro', $submission->award->name)

@section('content')
  @if($submission->status === 'pending_consent')
    <div class="nm-form">
      <p><b>{{ $submission->nominator_name }}</b> has nominated <b>{{ $submission->nominee_name }}</b> for the
        <b>{{ $submission->award->name }}</b> award, in the {{ $region['label'] }} edition.</p>
      <p>If you accept, we will review the nomination. This may include independent verification and due diligence. See our
        <a href="{{ route('show_policy') }}" target="_blank" rel="noopener noreferrer">privacy policy</a> and
        <a href="{{ route('show_tc') }}" target="_blank" rel="noopener noreferrer">terms and conditions</a>.</p>

      <form class="nm-answer" method="POST" action="{{ route('nominate.consent.respond', [$region['key'], $token]) }}">
        @csrf
        <button class="btn btn-gold" name="answer" value="accept">Accept nomination</button>
        <button class="btn" name="answer" value="decline">Decline</button>
      </form>
    </div>
  @elseif($accepted)
    <p><b>Thank you. You have accepted this nomination.</b> You don't need to do anything else.</p>
  @else
    <p><b>This nomination is closed.</b> You don't need to do anything else.</p>
  @endif
@endsection
