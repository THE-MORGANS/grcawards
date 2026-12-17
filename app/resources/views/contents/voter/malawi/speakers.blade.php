@extends('contents.voter.events.layout')
@section('heading', 'Meet the voices shaping the conversation')
@section('intro', 'The conference will feature senior public leaders, regulators, board members, chief executives and experienced practitioners from Malawi and the wider regional and international community.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div>
      <h2 class="sec-title">Who will speak</h2>
      <p class="sec-intro">Speaker announcements will be published as written confirmations are received.</p>
      <a class="btn btn-navy home-more" href="{{ route('event.show', ['event' => 'malawi-2027', 'page' => 'contact', 'about' => 'Speaker announcements']) }}#form">Get speaker announcements</a>
    </div>
    <ul class="home-rows">
      @foreach([
        'Keynote speakers',
        'Regulatory and public-sector leaders',
        'Board members and business executives',
        'Governance, risk, compliance and assurance practitioners',
        'Technology, cybersecurity, data and responsible-AI specialists',
        'Sustainability, procurement and institutional-resilience professionals',
        'Moderators and session chairs',
      ] as $who)<li><span>{{ $who }}</span></li>@endforeach
    </ul>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">Speaker participation policy</h2>
    <div class="mw-text">
      <p>Speaker participation is by formal invitation or approved programme selection. A speaking role is not confirmed until the Organising Committee has issued written confirmation. Speakers receive one personal conference pass.</p>
      <p>Travel, accommodation and related expenses are not covered unless expressly agreed in writing. Any approved honorarium or expense arrangement must be recorded in the speaker agreement.</p>
      <p>Commercial presentations and product pitches are not accepted as independent thought-leadership sessions. Organisations seeking branded speaking opportunities should review the <a href="{{ route('event.show', ['malawi-2027', 'sponsor']) }}">sponsorship options</a>.</p>
    </div>
  </div>
</section>
@endsection
