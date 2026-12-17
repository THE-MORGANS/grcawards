@extends('contents.voter.events.layout')
@section('heading', 'Contact the Organising Committee')
@section('intro', 'For registration, sponsorship, exhibition, speaker and media enquiries.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Send us a message</h2>
      <p>Or email <a href="mailto:{{ $event['email'] }}">{{ $event['email'] }}</a>.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'contact', 'preset' => ['about' => request()->query('about')]])
  </div>
</section>

<section class="band cream" id="media">
  <div class="wrap home-split">
    <h2 class="sec-title">Media accreditation</h2>
    <div class="mw-text">
      <p>Professional journalists, editors, broadcasters and recognised media organisations may apply for accreditation. Accreditation is limited and subject to review. Submission of an application does not guarantee approval or unrestricted access.</p>
      <p>Applicants may be asked to provide identification, commissioning evidence, examples of recent work, publication details and the intended scope of coverage. Commercial content creators and marketing representatives may be directed to a media-partnership or paid attendance option.</p>
      <div class="cta-row">
        <a class="btn btn-crimson" href="{{ route('event.show', ['event' => 'malawi-2027', 'page' => 'contact', 'about' => 'Media accreditation']) }}#form">Apply for media accreditation</a>
        <a class="btn btn-ghost" href="{{ route('event.show', ['event' => 'malawi-2027', 'page' => 'contact', 'about' => 'Media kit']) }}#form">Request the media kit</a>
      </div>
    </div>
  </div>
</section>
@endsection
