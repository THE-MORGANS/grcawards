@extends('contents.voter.events.layout')
@section('heading', $event['theme'])
@section('intro')
GRC &amp; Financial Crime Prevention Conference Malawi 2027. Building resilient institutions, trusted markets and a future of responsible AI, regulatory cooperation and financial crime prevention.
@endsection

@section('body')
<section class="band white">
  <div class="wrap">
    <dl class="mw-facts">
      <div><dt>Date</dt><dd>Friday, 20 August 2027</dd></div>
      <div><dt>Location</dt><dd>Lilongwe, Malawi</dd></div>
      <div><dt>Venue</dt><dd>To be announced</dd></div>
      <div><dt>Format</dt><dd>In-person conference and exhibition</dd></div>
    </dl>
    <div class="mw-lead">
      <p class="first">Institutions are being tested from every direction. Economic uncertainty, political pressure, cyber threats, climate disruption, rapidly evolving technology and changing regulatory expectations are reshaping how organisations govern, manage risk and earn public trust.</p>
      <div>
        <p>The conference will bring together leaders and practitioners from the public, private and non-profit sectors for one focused day of practical discussion, professional learning and cross-border collaboration. It will examine governance, enterprise risk, regulatory compliance, ethics, responsible technology, sustainability, institutional resilience and financial integrity as connected leadership responsibilities.</p>
        <p>This is not a financial-sector-only event. It is designed for every organisation that must make responsible decisions, protect its stakeholders and remain resilient in a complex world.</p>
        <div class="cta-row">
          <a class="btn btn-crimson" href="{{ route('event.show', ['malawi-2027', 'attend']) }}">Register to attend</a>
          <a class="btn btn-ghost" href="{{ route('event.show', ['malawi-2027', 'programme']) }}">Explore the programme</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="home-judges">
  <img src="{{ asset('assets/images/past_events/event11.jpeg') }}" alt="A speaker at a previous GRC and Financial Crime Prevention event" loading="lazy">
  <div>
    <h2 class="sec-title">At a glance</h2>
    <ul class="mw-list on-dark">
      <li>One full day of high-level keynotes and challenging plenary conversations</li>
      <li>200 to 300 leaders, regulators, practitioners and decision-makers</li>
      <li>Cross-sector participation from Malawi, Southern Africa and the wider international community</li>
      <li>A professional exhibition showcasing relevant services, technologies and solutions</li>
      <li>Practical discussion on governance, risk, compliance, AI, cybersecurity, sustainability and financial integrity</li>
      <li>Structured networking with institutions, professional bodies, businesses and public-sector leaders</li>
    </ul>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <div>
      <h2 class="sec-title">Why attend?</h2>
      <p class="sec-intro">You will leave with clearer answers to questions that organisations can no longer afford to treat separately.</p>
    </div>
    <ul class="home-rows">
      @foreach([
        'How should boards and executives govern through political, economic and technological uncertainty?',
        'How can organisations build risk systems that anticipate disruption instead of simply documenting it?',
        'Who is accountable when AI-supported decisions cause harm or unfair outcomes?',
        'How can compliance support responsible growth without becoming a box-ticking exercise?',
        'What does meaningful public accountability look like in procurement, infrastructure and service delivery?',
        'How can Malawi and its regional partners strengthen trusted markets and institutional cooperation?',
      ] as $question)
      <li><span>{{ $question }}</span></li>
      @endforeach
    </ul>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <h2 class="sec-title">Conference pillars</h2>
    <div class="mw-cols">
      @foreach([
        'Governance and ethical leadership' => 'Board accountability, institutional independence, professional ethics, public trust and responsible decision-making.',
        'Enterprise risk and resilience' => 'Economic volatility, geopolitical pressure, climate risk, business continuity, supply-chain disruption and crisis preparedness.',
        'Compliance and regulatory change' => 'Practical compliance across financial and non-financial sectors, proportionate controls and regulatory cooperation.',
        'Responsible AI and digital trust' => 'Agentic AI, algorithmic accountability, data protection, cybersecurity, deepfakes and technology governance.',
        'Sustainability and public accountability' => 'ESG, procurement integrity, infrastructure governance, value for money and responsible development.',
        'Financial integrity' => 'Fraud, corruption, illicit financial flows, tax crime, AML/CFT and coordinated prevention and enforcement.',
      ] as $pillar => $text)
      <div><h3>{{ $pillar }}</h3><p>{{ $text }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <h2 class="sec-title">Who should attend?</h2>
    <ul class="mw-list two">
      <li>Board members, chief executives and senior management</li>
      <li>Governance, risk, compliance and ethics professionals</li>
      <li>Public-sector leaders, regulators and policymakers</li>
      <li>Internal auditors, external auditors and assurance professionals</li>
      <li>Legal, procurement and company-secretariat professionals</li>
      <li>Cybersecurity, data protection, technology and responsible-AI leaders</li>
      <li>Banking, insurance, telecommunications and FinTech professionals</li>
      <li>Mining, agriculture, energy, manufacturing, healthcare and infrastructure leaders</li>
      <li>Universities, professional bodies, development organisations and civil society</li>
      <li>Financial crime prevention, investigations and law-enforcement professionals</li>
      <li>Students and early-career professionals preparing for GRC-related careers</li>
    </ul>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">Places are limited</h2>
    <div>
      <p class="sec-intro" style="margin-top:0">Register early to secure the best available rate and guarantee access to the full conference and exhibition programme.</p>
      <div class="cta-row">
        <a class="btn btn-crimson" href="{{ route('event.show', ['malawi-2027', 'attend']) }}#form">Secure your place</a>
        <a class="btn btn-ghost" href="{{ route('event.show', ['malawi-2027', 'attend']) }}#tickets">View ticket options</a>
      </div>
    </div>
  </div>
</section>
@endsection
