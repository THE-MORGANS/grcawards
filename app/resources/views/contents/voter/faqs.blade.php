@extends('layouts.page')

@section('title', 'FAQs')
@section('crumb', 'FAQs')
@section('heading')
  Frequently asked <span class="ac">questions.</span>
@endsection
@section('intro', 'Nominations, judging, voting and taking part.')

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="faq">
      @foreach([
        'Who can be nominated?' => 'Eligible individuals, organisations, teams and institutions across financial and non-financial sectors.',
        'How many awards are available?' => 'Up to 30 per region, across eight categories.',
        'Which regions are covered?' => 'Africa, Europe, Middle East & Asia-Pacific, and the Americas.',
        'Can I nominate myself or another person?' => 'Yes. If you nominate someone else, they must agree before the nomination is assessed.',
        'Can I enter multiple awards?' => 'Yes, up to three distinct awards per regional edition.',
        'Can a multinational enter different regions?' => 'Yes, for distinct regional operations and achievements.',
        'How are winners selected?' => 'Most awards are decided 75% by independent judging and 25% by verified public voting. A few designated awards are decided by judges only.',
        'Does the highest public vote guarantee winning?' => 'No. Independent judging and integrity checks apply.',
        'Can sponsors influence results?' => 'No.',
        'Must nominees buy tickets to win?' => 'No. Attendance and registration are separate from the awards.',
        'Can confidential evidence be submitted?' => 'Only with appropriate authorisation. Please redact sensitive information.',
        'Will all 30 awards be presented?' => 'Not necessarily. An award may be withheld.',
        'Can a nomination be disqualified?' => 'Yes, after appropriate review, for material breaches or ineligibility.',
        'Can I become a judge?' => 'Expressions of interest are welcome, subject to expertise and conflict checks.',
        'Can my organisation exhibit or sponsor?' => 'Yes, subject to availability and partnership terms.',
        'How do I contact the organiser?' => 'Email events@grcfincrimeawards.com.',
      ] as $question => $answer)
      <details>
        <summary>{{ $question }}</summary>
        <p>{{ $answer }}</p>
      </details>
      @endforeach
    </div>

    <div class="callout center" style="max-width:820px;margin:30px auto 0">
      <h3>Still have a question?</h3>
      <a class="btn btn-crimson" style="margin-top:12px" href="{{ route('show_contact') }}">Contact Us →</a>
    </div>
  </div>
</section>
@endsection
