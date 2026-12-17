@extends('contents.voter.events.layout')
@section('heading', 'Programme')
@section('intro', 'Designed around difficult decisions, not comfortable speeches. Keynotes and plenary discussions will examine how leaders can translate principles into governance systems, risk decisions, professional conduct and measurable institutional outcomes.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div>
      <h2 class="sec-title">Provisional agenda</h2>
      <p class="sec-intro">Friday, 20 August 2027. All times are Central Africa Time (CAT). The final programme and speaker allocation will be published after confirmations are complete.</p>
    </div>
    <ol class="mw-agenda">
      @foreach($event['agenda'] as [$time, $session])
      <li class="{{ \Illuminate\Support\Str::contains($session, ['break', 'Lunch', 'Registration']) ? 'pause' : '' }}"><span class="time">{{ $time }}</span><span>{{ $session }}</span></li>
      @endforeach
    </ol>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <h2 class="sec-title">Plenary themes</h2>
    <div class="mw-cols">
      @foreach([
        'Governance and leadership under pressure' => 'Political influence, board accountability, institutional independence, professional ethics and public trust.',
        'Enterprise risk in an uncertain world' => 'Economic volatility, climate events, geopolitical tensions, supply-chain failure, operational resilience and crisis preparedness.',
        'Responsible AI, cybersecurity and digital governance' => 'Agentic AI, deepfakes, privacy, cyber risk, automated decision-making and accountability for technology outcomes.',
        'Compliance beyond the financial sector' => 'The practical compliance challenges facing mining, agriculture, healthcare, telecommunications, energy, infrastructure, education and non-profit organisations.',
        'Procurement, infrastructure and public accountability' => 'Transparent procurement, contract management, public-private partnerships, project failure, conflicts of interest and value for money.',
        'Sustainability, climate risk and responsible growth' => 'Whether ESG and sustainability commitments are changing decisions, improving resilience and protecting communities.',
        'Financial integrity and cross-border cooperation' => 'Fraud, corruption, tax crime, illicit financial flows, AML/CFT, enforcement cooperation and recovery of public and private assets.',
      ] as $theme => $text)
      <div><h3>{{ $theme }}</h3><p>{{ $text }}</p></div>
      @endforeach
    </div>
    <p class="mw-small">The programme is provisional and may change to accommodate confirmed speakers, institutional requirements or operational circumstances. Any material change will be published on the website and communicated to registered delegates.</p>
  </div>
</section>
@endsection
