@extends('contents.voter.events.layout')
@section('heading', 'Connecting markets. Building resilient businesses.')
@section('intro', 'The East African CEO Business Forum, Exhibition & Awards brings together CEOs, founders, investors, policymakers and industry leaders for business dialogue, commercial connections and recognition of enterprise excellence.')

@section('body')
<section class="band white">
  <div class="wrap">
    <dl class="mw-facts">
      <div><dt>Date</dt><dd>2027, to be announced</dd></div>
      <div><dt>Host city</dt><dd>Nairobi, Kenya</dd></div>
      <div><dt>Venue</dt><dd>To be announced</dd></div>
      <div><dt>Format</dt><dd>Full-day forum, exhibition and awards</dd></div>
    </dl>
    <div class="mw-lead">
      <p class="first">Growing a business requires access to the right people, reliable information, investment and markets. For leaders working across borders, it also means understanding different operating environments and building relationships they can trust.</p>
      <div>
        <p>The Forum creates space for those conversations and connections. It brings business decision-makers together around practical priorities: expanding into new markets, improving productivity, securing investment, developing talent and building organisations that can withstand change.</p>
        <p>Alongside the annual event, it is being developed as a year-round platform for executive engagement, knowledge exchange and regional business collaboration.</p>
        <div class="cta-row">
          <a class="btn btn-crimson" href="{{ route('event.show', [$key, 'register']) }}">Register your interest</a>
          <a class="btn btn-ghost" href="{{ route('event.show', [$key, 'programme']) }}">See the programme</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <h2 class="sec-title">What the day offers</h2>
    <div class="mw-cols">
      <div><h3>The Forum</h3><p>Executive discussions, market insights and business connections.</p><p><a href="{{ route('event.show', [$key, 'programme']) }}">See the programme</a></p></div>
      <div><h3>The Exhibition</h3><p>Products, services and innovations presented to a relevant business audience.</p><p><a href="{{ route('event.show', [$key, 'exhibition']) }}">Explore exhibition options</a></p></div>
      <div><h3>The Awards</h3><p>Recognition of leadership, enterprise achievement and measurable impact.</p><p><a href="{{ route('event.show', [$key, 'awards']) }}">See the proposed categories</a></p></div>
    </div>
  </div>
</section>

<section class="home-judges">
  <img src="{{ asset('assets/images/past_events/event13.jpeg') }}" alt="A guest listening to a discussion at a previous event by THE MORGANS" loading="lazy">
  <div>
    <h2 class="sec-title">Why attend</h2>
    <div class="ev-why">
      <h3>Build relevant business relationships</h3>
      <p>Structured networking and facilitated introductions will help you meet leaders whose organisations, expertise or investment interests match your priorities.</p>
      <h3>Explore markets and partnerships</h3>
      <p>Discuss regional expansion, distribution, procurement, joint ventures and investment with organisations active in the region.</p>
      <h3>Gain practical insights</h3>
      <p>Hear how leaders are approaching growth, technology, talent, financing and operational challenges.</p>
      <h3>Raise your organisation’s profile</h3>
      <p>Take part through exhibition, sponsorship, speaking or business showcases, subject to selection and package terms.</p>
    </div>
  </div>
</section>

<section class="band white">
  <div class="wrap mw-pair">
    <div>
      <h2 class="sec-title">Who should participate</h2>
      <p class="sec-intro">Leaders and organisations with an interest in doing business in East Africa, including international organisations seeking local partnerships.</p>
    </div>
    <ul class="mw-list">
      <li>CEOs, managing directors and board members</li>
      <li>Founders, entrepreneurs and business owners</li>
      <li>Senior executives responsible for strategy, finance, operations and growth</li>
      <li>Investors, fund managers and development finance institutions</li>
      <li>Banks, insurers, fintech companies and professional advisers</li>
      <li>Manufacturers, exporters, distributors and logistics providers</li>
      <li>Technology companies and innovation-driven enterprises</li>
      <li>Public-sector leaders, investment promotion agencies and trade bodies</li>
      <li>Universities, research institutions and skills development organisations</li>
      <li>Business associations, chambers of commerce and enterprise support networks</li>
    </ul>
  </div>
</section>

<section class="band cream">
  <div class="wrap mw-pair">
    <div>
      <h2 class="sec-title">Our purpose</h2>
      <p class="sec-intro">To strengthen business connections across East Africa by helping leaders exchange knowledge, identify commercial opportunities and develop partnerships that support sustainable growth.</p>
    </div>
    <ul class="mw-list">
      <li>Connect businesses across sectors and regional markets</li>
      <li>Facilitate introductions between enterprises, investors and potential partners</li>
      <li>Encourage trade, enterprise development and responsible investment</li>
      <li>Support innovation, digital adoption and operational improvement</li>
      <li>Promote effective leadership, governance and business resilience</li>
      <li>Recognise organisations and individuals delivering demonstrable results</li>
      <li>Help established businesses, SMEs and emerging enterprises learn from one another</li>
    </ul>
  </div>
</section>

<section class="band white">
  <div class="wrap home-split">
    <h2 class="sec-title">About THE MORGANS</h2>
    <div class="mw-text">
      <p>The Forum is an initiative by THE MORGANS Consortium. Its Founder and Convener is Dr Foluso Amusa, who founded the Consortium.</p>
      <p>It builds on the Consortium’s experience convening professional communities and delivering business-focused events, including the GRC &amp; Financial Crime Prevention Awards &amp; Summit.</p>
      <p><a href="https://morgansconsortium.com" target="_blank" rel="noopener">Learn about THE MORGANS Consortium</a></p>
      <p class="mw-small">Participation creates opportunities for engagement. Commercial agreements, funding and other outcomes remain subject to participants’ own decisions and due diligence.</p>
    </div>
  </div>
</section>
@endsection
