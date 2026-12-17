@extends('contents.voter.events.layout')
@section('heading', $event['theme'])
@section('intro', 'Implementation, enforcement and credible results in financial crime and cyber security. Policy is the easy part.')

@section('body')
<section class="band white">
  <div class="wrap">
    <dl class="mw-facts">
      <div><dt>Dates</dt><dd>27–28 July 2027</dd></div>
      <div><dt>Location</dt><dd>Sandton, Johannesburg</dd></div>
      <div><dt>Venue</dt><dd>To be announced</dd></div>
      <div><dt>Format</dt><dd>Two-day working conference, in person</dd></div>
    </dl>
    <div class="mw-lead">
      <p class="first">Every jurisdiction can produce a strategy. Most can produce a law. The harder question, the one this conference exists for, is whether any of it reaches the ground, whether anybody is held to it, and whether the result can be demonstrated to someone who is not inclined to be generous.</p>
      <div>
        <p>South Africa makes an unusually good place to ask it, because two deadlines have now passed and the evidence exists. It came off the FATF grey list in October 2025 and off the European Union’s high-risk list three months later. And since June 2025 its financial institutions have been subject to a Joint Standard on cybersecurity and cyber resilience, with a compliance deadline that fell in 2026.</p>
        <p>Two mandates. Two deadlines. Two years of implementation. This is where we find out what it produced.</p>
        <div class="cta-row">
          <a class="btn btn-crimson" href="{{ route('event.show', [$key, 'register']) }}">Register</a>
          <a class="btn btn-ghost" href="{{ route('event.show', [$key, 'programme']) }}">See the programme</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <h2 class="sec-title">Three questions run through the programme</h2>
    <div class="mw-cols">
      <div><h3>Implementation</h3><p>What was actually built, by government and by institutions, and what quietly stopped once nobody was counting.</p></div>
      <div><h3>Enforcement</h3><p>What happens when a finding repeats. Supervision, sanction and prosecution, and whether the record deters anyone.</p></div>
      <div><h3>Credible results</h3><p>The hardest of the three. What counts as evidence of effectiveness, who accepts it, and how you prove a thing did not happen.</p></div>
    </div>
  </div>
</section>

<section class="home-judges">
  <img src="{{ asset('assets/images/past_events/event10.jpeg') }}" alt="A panellist speaking at a previous GRC and Financial Crime Prevention event" loading="lazy">
  <div>
    <h2 class="sec-title">Why Johannesburg, why now</h2>
    <div class="ev-why">
      <h3>The people who did it are here</h3>
      <p>The Reserve Bank, the Prudential Authority, the Financial Sector Conduct Authority, the Financial Intelligence Centre and the National Prosecuting Authority are within an hour of Sandton, as are the headquarters of every major South African bank and the Johannesburg Stock Exchange.</p>
      <h3>Both deadlines have passed</h3>
      <p>Implementation questions are unanswerable while the work is still in flight. By July 2027 there is a record to examine.</p>
      <h3>The rest of the continent has a stake in the answer</h3>
      <p>Several African jurisdictions are working through financial crime action plans and drafting cyber legislation at the same time, with the same constrained agencies. What South Africa sustained, what it dropped and what it would do differently is worth more to them than another round of guidance.</p>
    </div>
  </div>
</section>

<section class="band white">
  <div class="wrap">
    <h2 class="sec-title">Who it is for</h2>
    <p class="sec-intro">If your job is to make an institution hard to misuse, or to prove that you have, this is built for you.</p>
    <div class="mw-cols ev-roles">
      @foreach([
        'Financial crime and compliance' => ['Money Laundering Reporting Officers', 'Heads of Financial Crime', 'Chief Compliance Officers', 'Sanctions and screening leads', 'Fraud and forensic investigators'],
        'Cyber and technology' => ['Chief Information Security Officers', 'Heads of Information Security', 'Heads of Technology Risk', 'SOC, CSIRT and incident response', 'Data protection and privacy leads'],
        'Governance and oversight' => ['Chief Risk Officers', 'Heads of Internal Audit', 'Company Secretaries', 'Board and committee members', 'General Counsel'],
        'Public sector' => ['Regulators and supervisors', 'Financial intelligence staff', 'Law enforcement and prosecutors', 'Policy and national security officials', 'Development partners'],
      ] as $group => $roles)
      <div><h3>{{ $group }}</h3><ul>@foreach($roles as $role)<li>{{ $role }}</li>@endforeach</ul></div>
      @endforeach
    </div>
    <p class="mw-small">Neither financial crime nor cyber risk stayed inside banking. The obligations now reach across banking and payments, insurance and asset management, legal and professional services, technology and telecommunications, energy and mining, healthcare, real estate, transport and logistics, the public sector and the development and third sector.</p>
  </div>
</section>
@endsection
