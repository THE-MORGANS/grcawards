@extends('layouts.page')

@section('title', 'Nomination Guidelines & Integrity')
@section('crumb', 'Nomination Guidelines')
@section('heading')
  Nomination guidelines <span class="ac">&amp; integrity.</span>
@endsection
@section('intro', 'Self-nominations and third-party nominations are welcome. If you nominate someone else, they must agree before the nomination is assessed.')

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="grid g2" style="align-items:start">
      <div class="card">
        <h3>General requirements</h3>
        <ul class="page-list">
          <li>Accurate and verifiable nomination information</li>
          <li>Meaningful activity or achievements in the selected region</li>
          <li>Supporting documentation</li>
          <li>Disclosure of material regulatory, legal or professional conduct matters</li>
          <li>Consent to independent verification and due diligence</li>
          <li>Compliance with the published rules and terms</li>
        </ul>
      </div>
      <div class="card">
        <h3>What to submit</h3>
        <ul class="page-list">
          <li>Nominee name, type, designation, organisation and country</li>
          <li>Regional edition, category and award</li>
          <li>Contact information and nomination consent</li>
          <li>A profile of up to 150 words</li>
          <li>A nomination statement of 500–800 words</li>
          <li>Three measurable achievements</li>
          <li>Up to three supporting documents</li>
          <li>Accuracy and privacy declarations</li>
        </ul>
      </div>
    </div>
    <div class="callout" style="margin-top:26px">
      <h3>Protect sensitive information</h3>
      <p>Anonymise or redact sensitive evidence. Do not submit confidential customer data, privileged documents, classified information or investigation materials without authorisation.</p>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <div class="sec-eyebrow">Integrity</div>
    <h2 class="sec-title">Independence <span class="ac">and fairness.</span></h2>
    <p class="sec-intro">Award decisions are independent of sponsorship, commercial relationships, ticket purchases and attendance. No purchase is required to win. Sponsors and partners must not influence nomination, shortlisting or assessment, and organisations controlled by the organiser cannot enter competitive awards.</p>
    <p class="sec-intro">Material misrepresentation, fabricated evidence, fraudulent voting, bribery, undisclosed conflicts, serious misconduct or eligibility breaches may lead to disqualification or withdrawal after a documented review. Unverified allegations alone are not automatic grounds for disqualification, and nominees should have an opportunity to respond.</p>
  </div>
</section>

<section class="band white" id="voting">
  <div class="wrap">
    <div class="sec-eyebrow">Public voting</div>
    <h2 class="sec-title">Your voice <span class="ac">matters.</span></h2>
    <ul class="page-list sec-intro">
      <li>One verified vote per voter, per award, per regional edition</li>
      <li>You may vote in more than one category</li>
      <li>Automated voting, duplicate accounts, purchased votes and improper incentives are prohibited</li>
      <li>Suspicious votes may be investigated and invalidated</li>
      <li>Votes must be submitted within the published dates</li>
    </ul>
  </div>
</section>
@endsection
