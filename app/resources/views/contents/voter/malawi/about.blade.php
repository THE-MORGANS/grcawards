@extends('contents.voter.events.layout')
@section('heading', 'About the conference')
@section('intro', 'A cross-sector leadership and professional-development platform created to help institutions respond to interconnected governance, risk, compliance, technology and integrity challenges.')

@section('body')
<section class="band white">
  <div class="wrap mw-lead">
    <p class="first">The conference will connect policymakers, regulators, business leaders, practitioners, academics, professional bodies, civil society and solution providers.</p>
    <p>Rather than treating governance, risk and compliance as isolated technical functions, the programme will examine how they shape leadership, investment, innovation, public confidence and long-term institutional performance.</p>
  </div>
</section>

<section class="band cream">
  <div class="wrap home-split">
    <h2 class="sec-title">Why Malawi?</h2>
    <div class="mw-text">
      <p>Malawi sits within a fast-changing regional environment shaped by digitalisation, infrastructure development, climate exposure, cross-border commerce and growing expectations of institutional accountability. Hosting the conference in Lilongwe creates a timely platform for Malawi-based leaders to engage with regional and international perspectives while ensuring that local priorities remain central to the conversation.</p>
      <p>The conference is intended to strengthen professional networks, elevate practical local experience and encourage collaboration that continues beyond the event itself.</p>
    </div>
  </div>
</section>

<section class="band navy">
  <div class="wrap home-split">
    <h2 class="sec-title">The 2027 theme: Integrity Without Borders</h2>
    <div class="mw-text">
      <p>Building resilient institutions, trusted markets and a future of responsible AI, regulatory cooperation and financial crime prevention.</p>
      <p>Integrity does not stop at an organisational, sectoral or national boundary. Decisions made in boardrooms, government departments, technology teams and supply chains can create consequences across entire markets and communities. The 2027 theme challenges leaders to consider how institutions can cooperate across borders, use technology responsibly and protect professional standards while responding to rapid change.</p>
    </div>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <h2 class="sec-title">Expected outcomes</h2>
    <ul class="home-rows">
      @foreach([
        'Stronger professional and institutional relationships across sectors',
        'Practical ideas for improving governance, risk and compliance arrangements',
        'Greater understanding of responsible AI and digital accountability',
        'Improved dialogue between regulators, businesses and professional communities',
        'More visible pathways for young and emerging GRC professionals',
        'A concise post-conference statement capturing agreed priorities and next steps',
      ] as $outcome)<li><span>{{ $outcome }}</span></li>@endforeach
    </ul>
  </div>
</section>

<section class="band cream">
  <div class="wrap mw-pair">
    <div class="mw-text">
      <h2 class="sec-title">About the organiser</h2>
      <p>THE MORGANS is an international, multidisciplinary organisation working across governance, risk and compliance, financial crime prevention, technology, professional education, recruitment, media and business advisory services.</p>
      <p>The conference forms part of the GRC &amp; Financial Crime Prevention global initiative founded and convened by Dr Foluso Saheed Amusa. Since 2021, the initiative has created platforms for professionals, institutions and public leaders to connect, share knowledge, recognise meaningful contribution and advance stronger approaches to governance, risk, compliance and financial integrity.</p>
    </div>
    <div class="mw-text">
      <h2 class="sec-title">Founder and convener</h2>
      <p><b>Dr Foluso Saheed Amusa, PhD</b><br>Founder and Convener, GRC &amp; Financial Crime Prevention Global Initiative<br>Founder and Group Managing Director, THE MORGANS</p>
      <p>Dr Amusa is a governance, risk, compliance, financial crime prevention, technology and programme-delivery professional. His work focuses on building practical platforms that connect policy, professional development, technology, institutional leadership and global collaboration.</p>
    </div>
  </div>
</section>
@endsection
