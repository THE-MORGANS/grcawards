@extends('contents.voter.events.layout')
@section('heading', 'About the Mid-Year Summit')
@section('intro', 'A global virtual forum for taking stock of the risks, regulatory developments and governance questions shaping the year.')

@section('body')
<section class="band white">
  <div class="wrap mw-lead">
    <p class="first">The summit offers a shorter and more concentrated counterpart to the initiative’s regional and annual in-person events.</p>
    <p>It connects public institutions, businesses, professional bodies, practitioners, academics and emerging professionals across borders. Its purpose is not simply to describe new risks, but to test whether existing governance and control arrangements remain fit for the decisions organisations are now making.</p>
  </div>
</section>

<section class="band navy">
  <div class="wrap home-split">
    <h2 class="sec-title">The 2027 theme: Governing Through Disruption</h2>
    <div class="mw-text">
      <p>Disruption is no longer an occasional event. It is the operating environment. Institutions are managing economic uncertainty, geopolitical tension, regulatory fragmentation, climate exposure, artificial intelligence, deepfakes, cybercrime and changing public expectations at the same time.</p>
      <p>The 2027 theme asks a direct question: are governance, risk and compliance systems helping leaders make better decisions, or are they documenting those decisions after the consequences have already emerged?</p>
    </div>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <h2 class="sec-title">Summit objectives</h2>
    <ul class="home-rows">
      @foreach([
        'Connect global GRC and financial-integrity communities at the midpoint of the year',
        'Examine emerging risks and regulatory priorities across sectors',
        'Advance responsible and accountable use of artificial intelligence',
        'Promote stronger links between governance, risk, compliance, ethics and institutional strategy',
        'Share practical experience that can improve professional and organisational decisions',
        'Create pathways for future collaboration, research, learning and regional engagement',
      ] as $objective)<li><span>{{ $objective }}</span></li>@endforeach
    </ul>
  </div>
</section>

<section class="band cream">
  <div class="wrap mw-pair">
    <div class="mw-text">
      <h2 class="sec-title">About the organiser</h2>
      <p>THE MORGANS is an international multidisciplinary organisation working across governance, risk and compliance, financial crime prevention, technology, professional education, recruitment, media and business advisory services.</p>
      <p>The summit forms part of the GRC &amp; Financial Crime Prevention global initiative founded and convened by Dr Foluso Saheed Amusa. Since 2021, the initiative has connected professionals and institutions through summits, awards, knowledge exchange, professional recognition and international collaboration.</p>
    </div>
    <div class="mw-text">
      <h2 class="sec-title">Founder and convener</h2>
      <p><b>Dr Foluso Saheed Amusa, PhD</b><br>Founder and Convener, GRC &amp; Financial Crime Prevention Global Initiative<br>Founder and Group Managing Director, THE MORGANS</p>
    </div>
  </div>
</section>
@endsection
