@extends('contents.voter.events.layout')
@section('heading', 'Frequently asked questions')
@section('intro', 'Joining, recording, certificates and taking part.')

@section('body')
<section class="band white">
  <div class="wrap">
    <div class="faq">
      @foreach([
        'When is the summit?' => 'Friday, 4 June 2027, from 12:00 to 16:00 UK time.',
        'Is the summit in person?' => 'No. The Mid-Year Summit is a fully virtual global event.',
        'How do I attend?' => 'Complete the official registration form. Approved registrants will receive controlled joining instructions by email.',
        'Can I share my joining link?' => 'No. Joining details are personal and must not be shared or posted publicly.',
        'Is the summit only for financial services?' => 'No. The programme addresses governance, risk, compliance, technology, sustainability, resilience and integrity across financial and non-financial sectors.',
        'Will the summit be recorded?' => 'The organiser may record selected sessions. Availability of recordings or extracts will be confirmed separately.',
        'Can participants record the sessions?' => 'No. Unauthorised recording, redistribution or rebroadcasting is prohibited.',
        'Will I receive a certificate?' => 'A certificate of participation may be issued to registered participants who meet the stated live-attendance requirement.',
        'Can I apply to speak?' => 'Expressions of interest may be considered, but speaking roles remain subject to programme fit, available space and written confirmation.',
        'Are speakers paid?' => 'Participation is generally voluntary. Any exceptional arrangement must be approved and recorded in writing.',
        'Can my organisation sponsor the summit?' => 'Yes. Partnership options include lead, thematic, session, knowledge, media and technology support.',
        'What technology do I need?' => 'Use a reliable internet connection, an updated browser or approved meeting application, working audio and, where relevant, a camera.',
        'What if I do not receive the joining email?' => 'Check your spam or junk folder, confirm that you used the correct email address and contact the summit team before the event.',
      ] as $question => $answer)
      <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
      @endforeach
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <h2 class="sec-title">Event notices</h2>
    <div class="mw-cols">
      <div><h3>Changes to the programme</h3><p>The Organising Committee may amend the programme, speakers, timings, platform or access arrangements where reasonably necessary. Published participation remains subject to confirmation. Views expressed by speakers and participants are their own and do not necessarily represent those of THE MORGANS or the Organising Committee.</p></div>
      <div><h3>Conduct</h3><p>Participants must behave professionally and must not share unlawful, discriminatory, abusive, confidential or commercially inappropriate content. The organiser may mute or remove a participant to protect the event, its speakers and attendees.</p></div>
      <div><h3>Recording</h3><p>The summit may be recorded, photographed or transcribed for reporting, archival, educational and promotional purposes.</p></div>
      <div><h3>Platform and access</h3><p>The organiser will take reasonable steps to deliver the virtual event but cannot guarantee uninterrupted access on every device, network or jurisdiction. Participants are responsible for testing their own equipment and connectivity.</p></div>
      <div><h3>Your information</h3><p>Registration information will be used to administer access, communicate summit information, protect platform security, issue certificates, meet legal obligations and manage relevant follow-up. See the <a href="{{ route('show_policy') }}">privacy policy</a>.</p></div>
    </div>
  </div>
</section>
@endsection
