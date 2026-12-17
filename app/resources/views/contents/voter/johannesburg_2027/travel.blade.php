@extends('contents.voter.events.layout')
@section('heading', 'Visas and travel')
@section('intro', 'Check your visa position early. Do not leave it to June.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <h2 class="sec-title">Visas and entry</h2>
    <div class="mw-text">
      <p>Entry requirements for South Africa vary by nationality, and several African passports that travel freely elsewhere on the continent require a visa here. South Africa is also moving from its e-visa to an Electronic Travel Authorisation, which covers a growing list of countries.</p>
      <p>Confirm your own requirement with the Department of Home Affairs or your nearest South African mission before you book, and start any application as early as it will be accepted.</p>
      <h3>Letters of invitation</h3>
      <p>We issue a letter of invitation to every registered delegate who needs one. Ask for yours when you <a href="{{ route('event.show', [$key, 'register']) }}#form">register</a>, and give your full name as it appears in your passport.</p>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <h2 class="sec-title">Getting there</h2>
    <div class="mw-cols two">
      <div><h3>Sandton, Johannesburg</h3><p>Sandton is Johannesburg’s financial district: the JSE, the major banks and a dense cluster of business hotels inside a walkable precinct. The venue will be announced here once it is confirmed.</p></div>
      <div><h3>Flying in</h3><p>OR Tambo International is one of Africa’s busiest airports, with direct services from most major African cities as well as Europe, the Gulf and Asia.</p></div>
      <div><h3>From the airport</h3><p>The Gautrain runs from OR Tambo International to Sandton in about 15 minutes, via Rhodesfield and Marlboro. Trains run from roughly 05:30 to 20:30. Check the Gautrain app for first and last services on your day of travel. Metered taxis and e-hailing also serve the route, but allow considerably longer in peak traffic.</p></div>
      <div><h3>Pack for winter</h3><p>July is mid-winter on the Highveld. Expect bright, dry, sunny days around 17–20°C and genuinely cold mornings and evenings, sometimes close to freezing. Many South African venues and hotels are not centrally heated, so bring a proper coat.</p></div>
    </div>
  </div>
</section>
@endsection
