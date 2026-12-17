@extends('contents.voter.events.layout')
@section('heading', 'Showcase your organisation to decision-makers')
@section('intro', 'The exhibition will provide a focused environment for relevant organisations to demonstrate services, technologies, research, training and institutional solutions to conference delegates.')

@section('body')
<section class="band white">
  <div class="wrap mw-pair">
    <div>
      <h2 class="sec-title">Who should exhibit?</h2>
      <ul class="mw-list">
        <li>GRC and enterprise-risk technology providers</li>
        <li>Cybersecurity, identity, data-protection and AI-governance companies</li>
        <li>Audit, advisory, legal and professional-services firms</li>
        <li>Financial institutions, insurers and FinTech providers</li>
        <li>Universities, professional bodies and training organisations</li>
        <li>Recruitment and workforce-development organisations</li>
        <li>Sustainability, procurement and resilience solution providers</li>
        <li>Relevant public institutions and development programmes</li>
      </ul>
    </div>
    <div>
      <h2 class="sec-title">What a package includes</h2>
      <ul class="mw-list">
        <li>Allocated exhibition space and table</li>
        <li>Two exhibitor passes</li>
        <li>Organisation name and logo on the exhibitor page</li>
        <li>Access to networking and catering</li>
        <li>Permission to display approved materials and demonstrate relevant solutions</li>
        <li>Post-event acknowledgement in the conference report</li>
      </ul>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Book an exhibition space</h2>
      <p>Final dimensions, equipment, power access, branding rules and fees will be stated in the exhibitor pack.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'exhibition'])
  </div>
</section>
@endsection
