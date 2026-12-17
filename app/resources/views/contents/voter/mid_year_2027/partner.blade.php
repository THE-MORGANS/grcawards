@extends('contents.voter.events.layout')
@section('heading', 'Support a global professional conversation')
@section('intro', 'Partnership supports accessible global learning while engaging a cross-sector audience of decision-makers and practitioners. Packages can be adapted to strategic priorities, geography and budget.')

@section('body')
<section class="band white">
  <div class="wrap">
    <h2 class="sec-title">Partnership opportunities</h2>
    <table class="mw-table">
      <thead><tr><th scope="col">Opportunity</th><th scope="col">Indicative value</th><th scope="col">Potential benefits</th></tr></thead>
      <tbody>
        @foreach($event['partnerships'] as [$name, $value, $benefits])
        <tr><th scope="row">{{ $name }}</th><td class="fee">{{ $value }}</td><td>{{ $benefits }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">Potential partner benefits</h2>
    <ul class="mw-list two">
      <li>Logo and profile on approved summit pages</li>
      <li>Recognition in selected digital communications</li>
      <li>Approved executive or technical participation</li>
      <li>Organisation registration allocation</li>
      <li>Branding on selected holding slides or programme materials</li>
      <li>Acknowledgement during the live summit</li>
      <li>Post-event visibility and access to approved public content</li>
    </ul>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Talk to us about partnership</h2>
      <p>Ask for the partnership prospectus, or tell us what you have in mind and we can discuss a custom package.</p>
      <p>Partnership does not guarantee regulatory endorsement, favourable coverage, access to confidential participant data or control over independent programme content.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'partnership'])
  </div>
</section>
@endsection
