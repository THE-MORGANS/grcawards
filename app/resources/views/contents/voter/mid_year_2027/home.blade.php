@extends('contents.voter.events.layout')
@section('heading', $event['theme'])
@section('intro', 'Reframing risk, compliance, responsible AI and institutional resilience for a changing world. The 2027 Mid-Year GRC & Financial Crime Prevention Summit.')

@section('body')
<section class="band white">
  <div class="wrap">
    <dl class="mw-facts">
      <div><dt>Date</dt><dd>Friday, 4 June 2027</dd></div>
      <div><dt>Time</dt><dd>12:00–16:00 UK time</dd></div>
      <div><dt>Format</dt><dd>Global virtual summit</dd></div>
      <div><dt>Access</dt><dd>Advance registration required</dd></div>
    </dl>
    <div class="mw-lead">
      <p class="first">The world is not waiting for governance systems to catch up. Artificial intelligence is changing decisions, geopolitical pressure is reshaping markets, cyber threats are becoming more convincing and organisations are being asked to remain compliant, resilient and trusted while moving faster than ever.</p>
      <div>
        <p>The 2027 Mid-Year GRC &amp; Financial Crime Prevention Summit will bring together leaders and practitioners from across the world for four focused hours of keynotes, challenging plenary conversations and practical professional insight.</p>
        <p>This is a cross-sector summit. It is designed for financial and non-financial institutions, public bodies, regulated businesses, technology companies, professional firms, universities and civil-society organisations that must govern responsibly through disruption.</p>
        <div class="cta-row">
          <a class="btn btn-crimson" href="{{ route('event.show', [$key, 'register']) }}">Register for the summit</a>
          <a class="btn btn-ghost" href="{{ route('event.show', [$key, 'partner']) }}">Explore partnership opportunities</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">What the summit will examine</h2>
    <ul class="home-rows">
      @foreach([
        'Board and executive accountability when decisions must be made quickly',
        'Enterprise risk in a world of geopolitical, climate, supply-chain and technology disruption',
        'Responsible AI, agentic systems, deepfakes and algorithmic accountability',
        'How compliance can enable responsible growth rather than merely record control activity',
        'Professional ethics when political, commercial or organisational pressure shapes decisions',
        'Digital trust, cybersecurity, privacy and third-party risk',
        'Financial integrity, fraud, corruption and cross-border regulatory cooperation',
      ] as $topic)<li><span>{{ $topic }}</span></li>@endforeach
    </ul>
  </div>
</section>

<section class="band white">
  <div class="wrap mw-pair">
    <div>
      <h2 class="sec-title">Why attend?</h2>
      <ul class="mw-list">
        <li>Hear how senior leaders and practitioners are responding to current global pressures.</li>
        <li>Understand the governance questions created by AI-supported and automated decisions.</li>
        <li>Compare risk and compliance approaches across sectors and jurisdictions.</li>
        <li>Gain practical ideas that can be applied within boards, functions, projects and operations.</li>
        <li>Connect with a global professional community without the cost of international travel.</li>
        <li>Receive a certificate of participation where the stated attendance requirements are met.</li>
      </ul>
    </div>
    <div>
      <h2 class="sec-title">Who should attend?</h2>
      <ul class="mw-list">
        <li>Board members, chief executives and senior leaders</li>
        <li>Governance, risk, compliance and ethics professionals</li>
        <li>Regulators, policymakers and public-sector leaders</li>
        <li>Internal auditors, external auditors, legal and assurance professionals</li>
        <li>Technology, cybersecurity, privacy, data and AI leaders</li>
        <li>Professionals in banking, insurance, telecoms, healthcare, mining, energy, agriculture, manufacturing and infrastructure</li>
        <li>Financial integrity, investigations and fraud-prevention professionals</li>
        <li>Academics, students and early-career professionals</li>
      </ul>
    </div>
  </div>
</section>
@endsection
