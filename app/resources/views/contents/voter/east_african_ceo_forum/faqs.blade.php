@extends('contents.voter.events.layout')
@section('heading', 'Frequently asked questions')
@section('intro', 'Dates, taking part, exhibiting, awards and membership.')

@section('body')
<section class="band white">
  <div class="wrap">
    <div class="faq">
      @foreach([
        'When and where will the inaugural event take place?' => 'The inaugural edition is planned for 2027, with Nairobi, Kenya proposed as the host city. The date and venue will be announced once confirmed.',
        'Is this a daytime event?' => 'Yes. The proposed programme runs from 8:00 am to 4:00 pm East Africa Time, including the Forum, exhibition, networking lunch and awards ceremony.',
        'Is participation limited to CEOs?' => 'CEOs and senior decision-makers are the core audience. Founders, investors, business owners, relevant professionals and institutional representatives are also welcome, subject to the registration criteria.',
        'Can organisations outside East Africa participate?' => 'Expressions of interest are welcome from international organisations seeking business engagement or partnerships in East Africa. Award eligibility will be governed by the published category rules.',
        'Can SMEs and startups exhibit?' => 'Yes. Exhibition interest is welcome from established companies, SMEs and startups. Allocation will depend on suitability, availability and booking terms.',
        'Are award nominations open?' => 'Not yet. Register your interest to receive the categories, eligibility rules and submission dates when nominations open.',
        'Do sponsors or exhibitors receive an award?' => 'Awards are determined through the judging process. Purchasing a sponsorship package, exhibition stand, membership or ticket does not secure an award.',
        'Does membership include event admission?' => 'Membership benefits and event admission entitlements will be stated in the published membership packages.',
        'Can I attend without joining as a member?' => 'Separate delegate registration is planned. Ticket options and prices will be published once confirmed.',
        'Will the event be available online?' => 'Any virtual participation arrangements will be announced with the final event details.',
        'Will delegate contact details be shared?' => 'Personal information will be handled in accordance with the applicable privacy notice and participant choices. Networking participation does not automatically authorise sharing contact details with exhibitors or sponsors.',
      ] as $question => $answer)
      <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
      @endforeach
    </div>
  </div>
</section>
@endsection
