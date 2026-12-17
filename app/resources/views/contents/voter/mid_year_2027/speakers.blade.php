@extends('contents.voter.events.layout')
@section('heading', 'Global perspectives, practical experience')
@section('intro', 'The summit will feature regulators, board and executive leaders, governance and risk professionals, compliance practitioners, technologists, academics and public-interest voices.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div>
      <h2 class="sec-title">Taking part as a speaker</h2>
      <p class="sec-intro">Speakers will be announced following written confirmation.</p>
      <a class="btn btn-navy home-more" href="{{ route('event.show', ['event' => $key, 'page' => 'contact', 'about' => 'Speaking']) }}#form">Express an interest in speaking</a>
    </div>
    <div class="mw-text">
      <p>Speaking roles are filled by formal invitation or approved programme selection. Submission of an expression of interest does not guarantee participation. Speakers are expected to contribute to a moderated, evidence-led discussion and avoid promotional presentations.</p>
      <p>The summit is virtual. Confirmed speakers must join the technical briefing, use a stable internet connection, take part from a quiet and professional environment and connect from a computer rather than a handheld device where possible.</p>
      <p>Speaker participation is generally voluntary. Any exceptional honorarium, production support or other arrangement must be approved and confirmed in writing before participation.</p>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">What we ask of speakers</h2>
    <ul class="home-rows">
      @foreach([
        'Approved biography, job title and headshot',
        'Written acceptance of the assigned session',
        'Consent for approved recording, photography and promotion',
        'Attendance at the technical briefing or rehearsal',
        'Joining the platform at least 30 minutes before the assigned session',
        'No sharing of private speaker or production links',
        'No unauthorised product pitch or confidential disclosure',
      ] as $requirement)<li><span>{{ $requirement }}</span></li>@endforeach
    </ul>
  </div>
</section>
@endsection
