@extends('layouts.page')

@section('title', 'Exhibition')
@section('crumb', 'Exhibition')
@section('heading')
  Summit <span class="ac">exhibition.</span>
@endsection
@section('intro', 'The exhibition gives technology companies, financial institutions, professional services and training organisations the chance to showcase solutions, engage decision-makers and develop commercial relationships.')

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="sec-eyebrow">Discussion areas</div>
    <h2 class="sec-title">Meet the people <span class="ac">shaping the profession.</span></h2>
    <p class="sec-intro">The Global Summit brings together business leaders, regulators, policymakers, public institutions, industry experts and technology innovators.</p>
    <ul class="page-list sec-intro">
      <li>Corporate governance and ethical leadership</li>
      <li>Enterprise and operational risk management</li>
      <li>Regulatory compliance, AML, CTF, fraud, bribery, corruption and sanctions</li>
      <li>AI, automation, digital assets and decentralised finance</li>
      <li>Cybersecurity, privacy and digital trust</li>
      <li>Internal audit and independent assurance</li>
      <li>Third-party risk, supply chain integrity, ESG and operational resilience</li>
      <li>Financial inclusion, consumer protection and cross-border collaboration</li>
      <li>Professional development and the future GRC workforce</li>
    </ul>
    <div class="cta-row" style="margin-top:28px">
      <a class="btn btn-crimson" href="{{ route('show_contact') }}">Book Exhibition Space</a>
      <a class="btn btn-navy" href="{{ route('show_sponsors') }}">Become a Partner</a>
    </div>
  </div>
</section>
@endsection
