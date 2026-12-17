@extends('contents.voter.events.layout')
@section('heading', 'Join the conference in Lilongwe')
@section('intro', 'Registration provides access to the full in-person conference programme, exhibition and professional networking experience. There is no virtual attendance option.')

@section('body')
<section class="band white" id="tickets">
  <div class="wrap">
    <h2 class="sec-title">Ticket options</h2>
    <table class="mw-table">
      <thead><tr><th scope="col">Ticket</th><th scope="col">Fee</th><th scope="col">Conditions</th></tr></thead>
      <tbody>
        @foreach($event['tickets'] as [$ticket, $fee, $conditions])
        <tr><th scope="row">{{ $ticket }}</th><td class="fee">{{ $fee }}</td><td>{{ $conditions }}</td></tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

<section class="band cream">
  <div class="wrap mw-pair">
    <div>
      <h2 class="sec-title">What your delegate pass includes</h2>
      <ul class="mw-list">
        <li>Access to all main conference sessions</li>
        <li>Access to the professional exhibition</li>
        <li>Conference materials</li>
        <li>Refreshment breaks and lunch</li>
        <li>Structured networking opportunities</li>
        <li>Certificate of participation</li>
      </ul>
    </div>
    <div>
      <h2 class="sec-title">What is not included</h2>
      <ul class="mw-list">
        <li>Travel to and from Malawi or Lilongwe</li>
        <li>Hotel accommodation</li>
        <li>Airport transfers and local transportation</li>
        <li>Visa, vaccination, insurance or other travel-related costs</li>
        <li>Personal expenses or services not expressly stated in the ticket description</li>
      </ul>
    </div>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Book your pass</h2>
      <p>No payment is taken on this page. A registration is not complete until cleared payment has been received and an official confirmation has been issued.</p>
      <h3>Group bookings</h3>
      <p>The group rate applies to five or more delegates from the same organisation or coordinated delegation. All names and contact details must be supplied, and the booking must be paid as one transaction unless otherwise approved. Delegate substitutions may be accepted before the published deadline.</p>
      <h3>Admission</h3>
      <p>Admission will be restricted to registered delegates, confirmed speakers, accredited media, exhibitors, sponsors and authorised event personnel. Attendees may be required to present valid identification and their registration confirmation.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'registration'])
  </div>
</section>
@endsection
