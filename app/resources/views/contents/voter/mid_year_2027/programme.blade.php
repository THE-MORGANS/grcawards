@extends('contents.voter.events.layout')
@section('heading', 'Programme')
@section('intro', 'Four hours of focused global conversation. Keynotes will set strategic direction, while moderated plenaries will prioritise difficult questions, contrasting perspectives and practical takeaways.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div>
      <h2 class="sec-title">Session times</h2>
      <p class="sec-intro">Friday, 4 June 2027. All times are UK time (British Summer Time). The final programme may change as speakers are confirmed.</p>
    </div>
    <ol class="mw-agenda">
      @foreach($event['agenda'] as [$time, $session])
      <li class="{{ $session === 'Short break' ? 'pause' : '' }}"><span class="time">{{ $time }}</span><span>{{ $session }}</span></li>
      @endforeach
    </ol>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <div>
      <h2 class="sec-title">Summit hours where you are</h2>
      <p class="sec-intro">These conversions are a guide. Please check them when you receive your calendar invitation.</p>
    </div>
    <dl class="ev-times">
      @foreach($event['times'] as $city => $time)
      <div><dt>{{ $city }}</dt><dd>{{ $time }}</dd></div>
      @endforeach
    </dl>
  </div>
</section>

<section class="band white">
  <div class="wrap">
    <h2 class="sec-title">The question behind each session</h2>
    <div class="mw-cols two">
      @foreach($event['sessions'] as [$title, $focus, $question])
      <div><h3>{{ $title }}</h3><p>{{ $focus }}</p><p class="ev-question">{{ $question }}</p></div>
      @endforeach
    </div>
  </div>
</section>
@endsection
