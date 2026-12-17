@extends('contents.voter.events.layout')
@section('heading', 'The CEO & Business Awards')
@section('intro', 'Recognising individuals and organisations demonstrating business achievement, effective leadership, innovation and responsible enterprise. The awards form part of the daytime event.')

@section('body')
<section class="band white">
  <div class="wrap">
    <h2 class="sec-title">Proposed categories</h2>
    <p class="sec-intro">Categories remain provisional until the awards framework is published. Nominations are not open yet.</p>
    <table class="mw-table">
      <thead><tr><th scope="col">Award</th><th scope="col">What it recognises</th></tr></thead>
      <tbody>
        @foreach($event['awards'] as $award => $recognition)
        <tr><th scope="row">{{ $award }}</th><td>{{ $recognition }}</td></tr>
        @endforeach
      </tbody>
    </table>
    <div class="cta-row" style="margin-top:32px">
      <a class="btn btn-crimson" href="{{ route('event.show', ['event' => $key, 'page' => 'register', 'for' => 'Receive award nomination updates']) }}#form">Register for nomination updates</a>
      <a class="btn btn-ghost" href="{{ route('event.show', ['event' => $key, 'page' => 'register', 'for' => 'Express interest in judging']) }}#form">Express interest in judging</a>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap mw-pair">
    <div class="mw-text">
      <h2 class="sec-title">Eligibility and nominations</h2>
      <p>Detailed rules will be published before nominations open. They will define:</p>
      <ul class="mw-list">
        <li>Eligible countries and the required connection to East African business</li>
        <li>Relevant operating and assessment periods</li>
        <li>Category-specific requirements</li>
        <li>Evidence and supporting information</li>
        <li>Submission deadlines and nomination terms</li>
      </ul>
      <p>Self-nominations and nominations submitted by others are planned. Third-party nominees will need to confirm their participation and the information submitted about them.</p>
    </div>
    <div class="mw-text">
      <h2 class="sec-title">How entries are judged</h2>
      <p>An independent judging panel will assess entries against published criteria, with eligibility checks, evidence review, conflict-of-interest declarations and proportionate verification. Depending on the category, it may consider:</p>
      <ul class="mw-list">
        <li>Leadership and strategic direction</li>
        <li>Business performance and progress</li>
        <li>Innovation and execution</li>
        <li>Governance and responsible conduct</li>
        <li>Customer, workforce or wider economic impact</li>
        <li>Evidence supporting the claimed results</li>
      </ul>
      <p>The organisers may withhold an award where entries do not meet the required standard.</p>
    </div>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <h2 class="sec-title">An award cannot be purchased</h2>
    <div class="mw-text">
      <p>Sponsorship, membership, exhibition bookings and ticket purchases will not influence judging. Any nomination or attendance charges will be disclosed before applications open.</p>
    </div>
  </div>
</section>
@endsection
