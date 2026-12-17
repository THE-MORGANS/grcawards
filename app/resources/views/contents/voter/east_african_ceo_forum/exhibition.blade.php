@extends('contents.voter.events.layout')
@section('heading', 'Put your business in front of decision-makers')
@section('intro', 'A dedicated space to present your capabilities, demonstrate solutions and meet prospective customers, partners and investors.')

@section('body')
<section class="band white">
  <div class="wrap">
    <h2 class="sec-title">Exhibition options</h2>
    <table class="mw-table">
      <thead><tr><th scope="col">Option</th><th scope="col">Intended use</th></tr></thead>
      <tbody>
        @foreach([
          'Standard exhibition stand' => 'Present your organisation, display materials and meet delegates',
          'Premium exhibition stand' => 'A larger presence with additional visibility, subject to the floor plan',
          'Innovation showcase' => 'A focused opportunity for startups and emerging businesses to demonstrate their solutions',
          'Sponsor pavilion' => 'Branded exhibition space linked to an agreed sponsorship package',
        ] as $option => $use)
        <tr><th scope="row">{{ $option }}</th><td>{{ $use }}</td></tr>
        @endforeach
      </tbody>
    </table>
    <p class="mw-small">Stand dimensions, prices, included passes, furniture, power, connectivity and branding specifications will be detailed in the exhibitor prospectus.</p>
    <div class="cta-row" style="margin-top:28px"><a class="btn btn-crimson" href="{{ route('event.show', ['event' => $key, 'page' => 'register', 'for' => 'Exhibit']) }}#form">Request the exhibitor prospectus</a></div>
  </div>
</section>

<section class="band cream">
  <div class="wrap mw-pair">
    <div class="mw-text">
      <h2 class="sec-title">What exhibitors can do</h2>
      <p>Exhibitors are invited from across the business community, including technology, finance, manufacturing, agriculture, energy, healthcare, logistics, education and professional services.</p>
      <p>Dedicated exhibition periods within the programme will give delegates time to visit stands and speak with participating organisations.</p>
    </div>
    <ul class="mw-list">
      <li>Demonstrate products and services</li>
      <li>Explain how your solutions address business needs</li>
      <li>Arrange conversations with prospective customers and partners</li>
      <li>Explore distribution and regional expansion opportunities</li>
      <li>Introduce new offerings and gather market feedback</li>
      <li>Build visibility within a cross-sector business audience</li>
    </ul>
  </div>
</section>
@endsection
