@extends('contents.voter.events.layout')
@section('heading', 'Frequently asked questions')
@section('intro', 'Tickets, speaking, sponsorship and what to expect on the day.')

@section('body')
<section class="band white">
  <div class="wrap">
    <div class="faq">
      @foreach([
        'When and where will the conference take place?' => 'The conference is scheduled for Friday, 20 August 2027 in Lilongwe, Malawi. The venue will be announced after contractual confirmation.',
        'Is the conference virtual or hybrid?' => 'No. The conference is a fully in-person event and no virtual attendance option will be offered.',
        'Is this event only for the financial sector?' => 'No. The programme covers governance, risk, compliance, leadership, technology, sustainability, public accountability and financial integrity across both financial and non-financial sectors.',
        'What does my ticket include?' => 'A standard delegate pass includes the main conference sessions, exhibition, conference materials, refreshment breaks, lunch, networking and a certificate of participation.',
        'Does the ticket include travel or accommodation?' => 'No. Delegates are responsible for their own travel, accommodation, transfers, visas, insurance and personal expenses.',
        'Are group discounts available?' => 'Yes. The proposed group rate applies to a minimum of five delegates booked and paid together, subject to the published terms.',
        'Can students attend?' => 'Yes. A limited student and recent-graduate allocation is planned. Valid evidence of eligibility will be required.',
        'How do I become a speaker?' => 'Most speaking roles are filled by formal invitation or approved programme selection. Expressions of interest may be considered, but submission does not guarantee a place.',
        'Are speakers paid?' => 'Speaker participation is generally voluntary. A limited honorarium or agreed expense arrangement may be approved for selected keynote speakers or specialist contributors and must be confirmed in writing.',
        'Can my organisation sponsor or exhibit?' => 'Yes. Sponsorship and exhibition opportunities are available for organisations whose work is relevant to the conference audience and values.',
        'Can sponsors nominate a speaker?' => 'A sponsor may propose a qualified representative, but every contribution remains subject to programme relevance, available space and editorial approval.',
        'Will the sessions be recorded?' => 'Photography and selected recording may take place. Registered participants will be informed through the event terms and on-site notices.',
        'Can I transfer my ticket to another person?' => 'Delegate substitutions may be permitted before the published deadline. Requests must be submitted in writing and approved by the registration team.',
        'What happens if the event is postponed or cancelled?' => 'The applicable refund, transfer or credit arrangements will follow the published booking terms. Delegates should avoid making non-refundable travel commitments until the venue and event are formally confirmed.',
        'Will I receive a certificate?' => 'Yes. Eligible registered delegates who attend the conference will receive a certificate of participation.',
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
      <div><h3>Changes to the event</h3><p>The Organising Committee reserves the right to amend the programme, speakers, timings, venue arrangements or other event details where reasonably necessary. Speaker participation is subject to confirmation and may change without prior notice. Views expressed by speakers, sponsors, exhibitors or delegates are their own and do not necessarily represent those of THE MORGANS or the Organising Committee.</p></div>
      <div><h3>Photography and recording</h3><p>Photography, audio recording and video recording may take place during the conference for reporting, archival and promotional purposes. Attendees who have specific concerns should contact the registration team before the event and speak to the accreditation desk on arrival.</p></div>
      <div><h3>Your information</h3><p>Personal information supplied through registration or enquiry forms will be used to administer participation, process payments, communicate event information, meet legal obligations and manage relevant post-event engagement. See the <a href="{{ route('show_policy') }}">privacy policy</a>.</p></div>
    </div>
  </div>
</section>
@endsection
