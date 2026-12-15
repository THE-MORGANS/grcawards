<!DOCTYPE html>
<html lang="en">
@section('title', 'About the Awards')

<head>
  @include('partials.voter.head')

  <link rel="stylesheet" href="{{ asset('assets/css/new_theme_design.css') }}?v=2">
</head>

<body>

  @include('partials.voter.preloader')
  @include('partials.voter.topbar_new_theme')

  <header class="page-hero">
    <div class="wrap">
      <div class="crumb"><a href="{{ route('landing.index') }}">Home</a> · About the Awards</div>
      <h1>About <span class="ac">the Awards</span></h1>
      <p>Recognising those who go beyond minimum regulatory requirements to set meaningful standards of excellence and
        deliver measurable results for their organisations, industries and society.</p>
    </div>
  </header>

  <section class="band white">
    <div class="wrap">
      <div class="grid g2" style="align-items:start">
        <div>
          <div class="sec-eyebrow">The Initiative</div>
          <h2 class="sec-title" style="font-size:28px">A purposeful journey to <span class="ac">raise global
              standards.</span></h2>
          <p class="sec-intro">The GRC &amp; Financial Crime Prevention Awards are a prestigious annual initiative
            honouring individuals, institutions and corporate entities demonstrating exceptional leadership,
            innovation and commitment across governance, risk, compliance, fraud prevention, cybersecurity and
            financial-crime prevention.</p>
          <p class="sec-intro">Powered by THE MORGANS Consortium, the platform brings together business leaders,
            regulators, government institutions, financial institutions, technology innovators, law enforcement
            agencies and academics from across the world, through four regional editions.</p>
          <a class="btn btn-navy" style="margin-top:18px" href="{{ route('about.history') }}">Our History &amp; Journey</a>
        </div>
        <div class="callout" id="impact">
          <h3>Our global impact</h3>
          <p>Beyond recognition, our purpose is to strengthen institutional governance, advance financial crime
            prevention, connect global professional communities, encourage responsible innovation and support
            diversity and professional development.</p>
          <p style="margin-top:12px">Our long-term ambition is a culture in which integrity and accountability underpin sustainable
            economic development.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="band cream" id="mission">
    <div class="wrap">
      <div class="sec-eyebrow">Vision, Mission &amp; Values</div>
      <h2 class="sec-title">What we <span class="ac">stand for.</span></h2>
      <div class="grid g3" style="margin-top:26px">
        <div class="card">
          <h3>Vision</h3>
          <p>To become a globally recognised platform for celebrating excellence in governance, risk management,
            compliance and financial crime prevention, inspiring a world where integrity, accountability and
            responsible leadership underpin institutional and economic development.</p>
        </div>
        <div class="card">
          <h3>Mission</h3>
          <p>To recognise exceptional achievements, promote international collaboration, advance professional
            standards and encourage innovative approaches to existing and emerging governance, regulatory and
            financial crime challenges.</p>
        </div>
        <div class="card">
          <h3>Core values</h3>
          <ul class="page-list">
            <li>Integrity and ethical leadership</li>
            <li>Independence and impartiality</li>
            <li>Transparency and accountability</li>
            <li>Professional excellence</li>
            <li>Innovation and continuous improvement</li>
            <li>Diversity, equity and inclusion</li>
            <li>Global collaboration</li>
            <li>Sustainable institutional development</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="band white">
    <div class="wrap">
      <div class="sec-eyebrow">Objectives</div>
      <h2 class="sec-title">Why these awards <span class="ac">matter.</span></h2>
      <div class="grid g3" style="margin-top:28px">
        <div class="card">
          <div class="k">01</div>
          <h3>Promote Regulatory Adherence</h3>
          <p>Support alignment with local and international GRC and financial-crime standards through credible
            recognition and benchmarking.</p>
        </div>
        <div class="card">
          <div class="k">02</div>
          <h3>Incentivise Ethical Innovation</h3>
          <p>Highlight cutting-edge approaches addressing digital fraud, cybercrime and cross-border compliance.</p>
        </div>
        <div class="card">
          <div class="k">03</div>
          <h3>Foster a Culture of Integrity</h3>
          <p>Recognise institutions embedding ethical conduct, digital resilience, transparency and governance.</p>
        </div>
        <div class="card">
          <div class="k">04</div>
          <h3>Encourage Benchmarking</h3>
          <p>Facilitate peer learning and alignment through industry-led case studies and best practice.</p>
        </div>
        <div class="card">
          <div class="k">05</div>
          <h3>Enhance Public Trust</h3>
          <p>An international platform demonstrating commitment to compliance, fraud prevention and ethics.</p>
        </div>
        <div class="card">
          <div class="k">06</div>
          <h3>Connect the Profession</h3>
          <p>Regional awards and summits that bring leaders, regulators and innovators together across borders.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="band cream">
    <div class="wrap">
      <div class="sec-eyebrow">Benefits of Participation</div>
      <h2 class="sec-title">Recognition that <span class="ac">works for you.</span></h2>
      <div class="grid g3" style="margin-top:26px">
        <div class="card icard"><span class="em">🔹</span>
          <div>
            <h3>Global Prestige</h3>
            <p>International visibility as leaders in risk, governance and ethical innovation.</p>
          </div>
        </div>
        <div class="card icard"><span class="em">🔹</span>
          <div>
            <h3>Best Practice</h3>
            <p>Insight into global standards to improve internal systems.</p>
          </div>
        </div>
        <div class="card icard"><span class="em">🔹</span>
          <div>
            <h3>Engagement &amp; Retention</h3>
            <p>Recognition boosts morale and strengthens retention.</p>
          </div>
        </div>
        <div class="card icard"><span class="em">🔹</span>
          <div>
            <h3>Compliance Culture</h3>
            <p>Reinforces governance, ethics and proactive alignment.</p>
          </div>
        </div>
        <div class="card icard"><span class="em">🔹</span>
          <div>
            <h3>Publicity</h3>
            <p>Cross-industry visibility and media reach across continents.</p>
          </div>
        </div>
        <div class="card icard"><span class="em">🔹</span>
          <div>
            <h3>Stakeholder Confidence</h3>
            <p>Builds trust among regulators, investors and customers.</p>
          </div>
        </div>
      </div>
      <div class="callout navy"
        style="margin-top:30px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px">
        <div>
          <h3 style="color:#fff">Call for partnerships &amp; collaboration</h3>
          <p style="color:#d3d9e8;font-size:14px">We welcome firms, regulatory bodies, academic institutions,
            RegTech companies and consultants.</p>
        </div>
        <a class="btn btn-gold" href="{{ route('show_contact') }}">Partner With Us →</a>
      </div>
    </div>
  </section>

  @include('partials.voter.footer_new_theme')

  @include('partials.voter.scripts')

</body>

</html>