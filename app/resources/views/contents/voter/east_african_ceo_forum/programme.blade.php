@extends('contents.voter.events.layout')
@section('heading', 'Programme')
@section('intro', 'A full day of business discussion, exhibition, networking and awards, finishing by 4:00 pm.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div>
      <h2 class="sec-title">Provisional schedule</h2>
      <p class="sec-intro">All times are East Africa Time. The programme may be adjusted as speakers and event arrangements are confirmed.</p>
      <div class="cta-row"><a class="btn btn-crimson" href="{{ route('event.show', ['event' => $key, 'page' => 'register', 'for' => 'Attend as a delegate']) }}#form">Receive programme updates</a></div>
    </div>
    <ol class="mw-agenda">
      @foreach($event['agenda'] as [$time, $session])
      <li class="{{ \Illuminate\Support\Str::contains($session, ['lunch', 'Registration', 'xhibition visits']) ? 'pause' : '' }}"><span class="time">{{ $time }}</span><span>{{ $session }}</span></li>
      @endforeach
    </ol>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <h2 class="sec-title">What we will discuss</h2>
    <p class="sec-intro">The decisions leaders face as they grow their organisations and operate across markets.</p>
    <div class="mw-cols two">
      @foreach([
        'Trade and regional expansion' => 'Market entry, distribution partnerships, export readiness, supply chains and cross-border operations.',
        'Investment and business finance' => 'Investment readiness, access to capital, working capital and financing growth.',
        'Leadership and governance' => 'Board effectiveness, executive accountability, succession and organisational culture.',
        'Technology and productivity' => 'AI adoption, digital transformation, automation, cybersecurity and customer experience.',
        'Business resilience' => 'Operational continuity, financial discipline, risk management and supply-chain resilience.',
        'People and skills' => 'Leadership development, talent retention, workforce capability and employment opportunities.',
        'Responsible growth' => 'Resource efficiency, sustainable operations and measurable community impact.',
        'Enterprise collaboration' => 'Connections between large organisations, SMEs, startups and local suppliers.',
      ] as $topic => $text)
      <div><h3>{{ $topic }}</h3><p>{{ $text }}</p></div>
      @endforeach
    </div>
    <p class="mw-small">The Forum will bring together perspectives from agriculture and food systems, financial services, technology, manufacturing, energy, infrastructure, construction, healthcare, tourism, logistics, education, retail and professional services.</p>
  </div>
</section>

<section class="band white">
  <div class="wrap mw-pair">
    <div class="mw-text">
      <h2 class="sec-title">Speak at the Forum</h2>
      <p>We welcome business leaders and specialists who can contribute practical experience, credible evidence and useful perspectives, through keynotes, panels, moderated discussions or business case studies.</p>
      <p>Submissions are reviewed against programme needs. An expression of interest does not confirm a speaking appointment.</p>
      <div class="cta-row"><a class="btn btn-crimson" href="{{ route('event.show', ['event' => $key, 'page' => 'register', 'for' => 'Speak or contribute']) }}#form">Submit speaker interest</a></div>
    </div>
    <div>
      <h2 class="sec-title">What to send us</h2>
      <ul class="mw-list">
        <li>Your name, role and organisation</li>
        <li>A short professional biography</li>
        <li>Your proposed topic</li>
        <li>The business challenge or opportunity you would address</li>
        <li>The experience or evidence you would bring</li>
        <li>Links to previous speaking engagements, where available</li>
      </ul>
    </div>
  </div>
</section>
@endsection
