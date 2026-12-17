@extends('contents.voter.events.layout')
@section('heading', 'Partner with a conference built around institutional trust')
@section('intro', 'Place your organisation within a cross-sector conversation involving public institutions, regulators, businesses, professional bodies, practitioners and emerging leaders. Partnership packages can be aligned with your strategic priorities, audience and available budget.')

@section('body')
<section class="band white">
  <div class="wrap">
    <h2 class="sec-title">Partnership opportunities</h2>
    <div class="mw-cols">
      @foreach($event['partnerships'] as $name => $text)
      <div><h3>{{ $name }}</h3><p>{{ $text }}</p></div>
      @endforeach
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap mw-pair">
    <div>
      <h2 class="sec-title">Suitable partners</h2>
      <ul class="mw-list">
        <li>Banks, insurers, payment providers and financial institutions</li>
        <li>Telecommunications, technology, cybersecurity and data companies</li>
        <li>Audit, legal, tax, advisory and professional-services firms</li>
        <li>Mining, energy, agriculture, manufacturing and infrastructure companies</li>
        <li>Universities, professional bodies and training providers</li>
        <li>Development agencies, NGOs and institutional-strengthening programmes</li>
        <li>Governance, risk, compliance and financial-integrity solution providers</li>
      </ul>
    </div>
    <div>
      <h2 class="sec-title">Potential partner benefits</h2>
      <p class="sec-intro">Benefits depend on the selected package and signed agreement and may include:</p>
      <ul class="mw-list">
        <li>Brand recognition across approved event materials</li>
        <li>Website profile and link</li>
        <li>Conference passes and reserved seating</li>
        <li>Exhibition space</li>
        <li>Approved speaking or panel representation</li>
        <li>Delegate engagement and networking opportunities</li>
        <li>Inclusion in selected media and promotional communications</li>
        <li>Professional photography and post-event visibility</li>
        <li>Acknowledgement during the conference</li>
      </ul>
    </div>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Talk to us about sponsorship</h2>
      <p>Ask for the sponsorship prospectus, or tell us what you have in mind and we can discuss a custom package.</p>
      <p>Speaking opportunities are subject to programme relevance and editorial approval. Sponsorship does not guarantee regulatory endorsement, an award, favourable coverage or access to confidential delegate data.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'sponsorship'])
  </div>
</section>
@endsection
