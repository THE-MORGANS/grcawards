<!DOCTYPE html>
<html lang="en">
@section('title', 'Home')

<head>
  @include('partials.voter.head')

  <link rel="stylesheet" href="{{ asset('assets/css/new_theme_design.css') }}">
</head>

<body>



  <!-- =============== PRELOADER =============== -->
  @include('partials.voter.preloader')
  @include('partials.voter.topbar_new_theme')

  <header class="hero">
    <div class="hero-slider">
      <div class="hero-slide active" style="background-image:url('{{ asset('assets/images/hero-slide-1.jpg') }}')"></div>
      <div class="hero-slide" style="background-image:url('{{ asset('assets/images/hero-slide-2.jpg') }}')"></div>
      <div class="hero-slide" style="background-image:url('{{ asset('assets/images/hero-slide-3.jpg') }}')"></div>
      <div class="hero-slide" style="background-image:url('{{ asset('assets/images/hero-slide-4.jpg') }}')"></div>
    </div>
    <div class="wrap">
      <div style="font-family:var(--sans);font-size:12px;letter-spacing:0.14em;text-transform:uppercase;color:var(--gold-soft);margin-bottom:14px">
        GRC &amp; Financial Crime Prevention Global Awards &amp; Summit</div>
      <h1>Celebrating Excellence. Strengthening Integrity. <span class="ac">Inspiring Global Change.</span></h1>
      <p class="lede">An international platform dedicated to recognising, celebrating and advancing excellence in
        governance, risk management, regulatory compliance, financial crime prevention, internal audit,
        cybersecurity, ethical leadership and institutional integrity.</p>
      <div class="cta-row">
        @if(\App\Services\CycleWindows::anyOpen('nominations'))
        <a class="btn btn-gold" href="{{ route('nominate.region') }}">Nominate Now →</a><a class="btn btn-ghost"
          href="{{ route('award.categories') }}">Explore Award Categories</a>
        @else
        <a class="btn btn-gold" href="{{ route('award.categories') }}">Explore Award Categories →</a><a class="btn btn-ghost"
          href="{{ route('show_all_winners') }}">Hall of Fame</a>
        @endif
      </div>
    </div>
  </header>

  <section class="band white">
    <div class="wrap">
      <div class="sec-eyebrow">Regional editions</div>
      <h2 class="sec-title">One global platform. <span class="ac">Four regional editions.</span></h2>
      <p class="sec-intro">Eight principal award categories and up to 30 awards per regional edition recognise
        excellence across financial and non-financial industries.</p>
      <div class="grid g4" style="margin-top:28px">
        @foreach(config('regions') as $region)
        <a class="card" href="{{ route('regions.show', $region['key']) }}">
          <h3>{{ $region['label'] }}</h3>
          <p style="margin-top:10px;font-weight:600;color:var(--gold-deep)">Explore →</p>
        </a>
        @endforeach
      </div>
    </div>
  </section>

  <section class="band cream">
    <div class="wrap">
      <div class="sec-eyebrow">About the awards</div>
      <h2 class="sec-title">Recognition that <span class="ac">means something.</span></h2>
      <p class="sec-intro">The awards celebrate those who go beyond minimum regulatory requirements to establish
        meaningful standards of excellence, deliver measurable results and contribute positively to their
        organisations, industries and society.</p>
      <p class="sec-intro">Powered by THE MORGANS Consortium, the platform brings together business leaders,
        regulators, government institutions, financial institutions, technology innovators, law enforcement agencies
        and academics from across the world.</p>
      <a class="btn btn-navy" style="margin-top:20px" href="{{ route('about_the_award') }}">About the Awards</a>
    </div>
  </section>

  <section class="band white">
    <div class="wrap center">
      <div class="sec-eyebrow">Trusted Across the Profession</div>
      <h2 class="sec-title">Recognising the leaders <span class="ac">raising the standard.</span></h2>
      <p class="sec-intro" style="margin:14px auto 0">Not a vendor showcase. MLROs, chief compliance officers, chief
        risk officers and heads of financial crime; board and audit committee members; regulators, supervisors and
        financial intelligence units; correspondent banking, sanctions and trade finance leads; and RegTech, fintech
        and payments risk leadership — whose work crosses African, European and international markets.</p>
    </div>
    <div class="marquee" style="margin-top:30px">
      <div class="track">
        <span>Equity Bank</span><span>KCB Group</span><span>Standard Bank</span><span>Access
          Bank</span><span>Flutterwave</span><span>Deloitte
          Africa</span><span>KPMG</span><span>PwC</span><span>EY</span><span>Moniepoint</span><span>ENSafrica</span>
        <span>Equity Bank</span><span>KCB Group</span><span>Standard Bank</span><span>Access
          Bank</span><span>Flutterwave</span><span>Deloitte
          Africa</span><span>KPMG</span><span>PwC</span><span>EY</span><span>Moniepoint</span><span>ENSafrica</span>
      </div>
    </div>
  </section>

  <!-- =============== PAST EVENTS SLIDESHOW =============== -->
  <section class="band white past-events-section">
    <style>
      .past-events-section {
        padding: 60px 0;
        background: #ffffff;
      }

      .events-slideshow-container {
        position: relative;
        max-width: 980px;
        margin: 0 auto;
        padding: 0 10px;
      }

      .slideshow-track-wrap {
        overflow: hidden;
        border-radius: 14px;
        box-shadow: 0 20px 45px rgba(14, 24, 56, 0.14);
        border: 1px solid var(--line-soft, #ece4d2);
        background: var(--navy-deep, #0e1838);
      }

      .slideshow-track {
        display: flex;
        transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1);
        will-change: transform;
      }

      .slideshow-slide {
        flex: 0 0 100%;
        min-width: 100%;
        box-sizing: border-box;
      }

      .slide-card {
        position: relative;
        width: 100%;
        height: 440px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        background: var(--navy-deep, #0e1838);
        overflow: hidden;
      }

      .real-slide-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 2;
      }

      .slide-caption {
        position: relative;
        z-index: 6;
        padding: 26px 32px;
        background: linear-gradient(to top, rgba(14, 24, 56, 0.95) 0%, rgba(14, 24, 56, 0.65) 75%, transparent 100%);
        color: #ffffff;
      }

      .caption-tag {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--gold, #c9a24b);
        margin-bottom: 6px;
      }

      .slide-caption h3 {
        font-size: 22px;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 6px;
        font-family: var(--sans);
      }

      .slide-caption p {
        font-size: 14px;
        color: #cbd5e1;
        line-height: 1.45;
        margin: 0;
      }

      .slideshow-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(22, 34, 76, 0.88);
        border: 1px solid rgba(201, 162, 75, 0.45);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        transition: all 0.25s ease;
        backdrop-filter: blur(4px);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
      }

      .slideshow-arrow:hover {
        background: var(--gold, #c9a24b);
        color: var(--navy-deep, #0e1838);
        border-color: var(--gold, #c9a24b);
        transform: translateY(-50%) scale(1.08);
      }

      .slideshow-arrow.prev {
        left: -18px;
      }

      .slideshow-arrow.next {
        right: -18px;
      }

      .slideshow-dots {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 20px;
      }

      .slideshow-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #cbd5e1;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        padding: 0;
      }

      .slideshow-dot.active {
        background: var(--gold, #c9a24b);
        width: 28px;
        border-radius: 10px;
      }

      @media (max-width: 768px) {
        .slide-card {
          height: 350px;
        }

        .slideshow-arrow.prev {
          left: 4px;
        }

        .slideshow-arrow.next {
          right: 4px;
        }

        .slide-caption {
          padding: 18px 20px;
        }

        .slide-caption h3 {
          font-size: 18px;
        }

        .slide-caption p {
          font-size: 12px;
        }
      }
    </style>

    @php
    $pastEventFiles = [
    'event1.jpeg', 'event2.jpeg', 'event3.jpeg', 'event4.jpeg', 'event5.jpeg',
    'event6.jpeg', 'event7.jpeg', 'event8.jpeg', 'event9.jpeg', 'event10.jpeg',
    'event11.jpeg', 'event12.jpeg', 'event13.jpeg', 'event14.jpeg', 'event15.jpeg',
    'event16.jpeg', 'event17.jpeg',
    ];
    $pastEventImages = array_map(fn($file) => asset('assets/images/past_events/' . $file), $pastEventFiles);
    @endphp

    <div class="wrap">
      <div class="center" style="margin-bottom:28px">
        <div class="sec-eyebrow">Past Events Gallery</div>
        <h2 class="sec-title">Highlights from <span class="ac">previous editions.</span></h2>
        <p class="sec-intro" style="margin:10px auto 0">Celebrating excellence, keynotes, panel discussions, and gala awards ceremonies across our past events.</p>
      </div>

      <div class="events-slideshow-container">
        <button type="button" class="slideshow-arrow prev" id="eventsPrevBtn" aria-label="Previous Slide">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>
        <button type="button" class="slideshow-arrow next" id="eventsNextBtn" aria-label="Next Slide">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>

        <div class="slideshow-track-wrap">
          <div class="slideshow-track" id="eventsSlideshowTrack">

            @foreach($pastEventImages as $index => $imgUrl)
            <div class="slideshow-slide {{ $loop->first ? 'active' : '' }}">
              <div class="slide-card">
                <img src="{{ $imgUrl }}" alt="Past Event Photo {{ $loop->iteration }}" class="real-slide-img" style="display:block; z-index:5;" />
                <div class="slide-caption">
                  <div class="caption-tag">Past Event Highlight</div>
                  <h3>GRC & FinCrime Summit</h3>
                  <p>Highlights from our previous annual awards and summit edition.</p>
                </div>
              </div>
            </div>
            @endforeach

          </div>
        </div>

        <div class="slideshow-dots" id="eventsSlideshowDots"></div>
      </div>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const track = document.getElementById('eventsSlideshowTrack');
        const slides = document.querySelectorAll('.slideshow-slide');
        const prevBtn = document.getElementById('eventsPrevBtn');
        const nextBtn = document.getElementById('eventsNextBtn');
        const dotsContainer = document.getElementById('eventsSlideshowDots');

        if (!track || slides.length === 0) return;

        let currentIndex = 0;
        let autoplayTimer = null;

        slides.forEach((_, index) => {
          const dot = document.createElement('button');
          dot.classList.add('slideshow-dot');
          if (index === 0) dot.classList.add('active');
          dot.setAttribute('aria-label', `Slide ${index + 1}`);
          dot.addEventListener('click', () => goToSlide(index));
          dotsContainer.appendChild(dot);
        });

        const dots = dotsContainer.querySelectorAll('.slideshow-dot');

        function updateSlideshow() {
          track.style.transform = `translateX(-${currentIndex * 100}%)`;
          dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
          });
          slides.forEach((slide, index) => {
            slide.classList.toggle('active', index === currentIndex);
          });
        }

        function goToSlide(index) {
          currentIndex = index;
          if (currentIndex >= slides.length) currentIndex = 0;
          if (currentIndex < 0) currentIndex = slides.length - 1;
          updateSlideshow();
          resetAutoplay();
        }

        function nextSlide() {
          goToSlide(currentIndex + 1);
        }

        function prevSlide() {
          goToSlide(currentIndex - 1);
        }

        function startAutoplay() {
          if (!autoplayTimer) {
            autoplayTimer = setInterval(nextSlide, 4500);
          }
        }

        function stopAutoplay() {
          if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
          }
        }

        function resetAutoplay() {
          stopAutoplay();
          startAutoplay();
        }

        if (prevBtn) prevBtn.addEventListener('click', prevSlide);
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);

        const container = document.querySelector('.events-slideshow-container');
        if (container) {
          container.addEventListener('mouseenter', stopAutoplay);
          container.addEventListener('mouseleave', startAutoplay);
        }

        let startX = 0;
        let isSwiping = false;

        track.addEventListener('touchstart', (e) => {
          startX = e.touches[0].clientX;
          isSwiping = true;
          stopAutoplay();
        }, {
          passive: true
        });

        track.addEventListener('touchend', (e) => {
          if (!isSwiping) return;
          const endX = e.changedTouches[0].clientX;
          const diffX = startX - endX;
          if (Math.abs(diffX) > 40) {
            if (diffX > 0) nextSlide();
            else prevSlide();
          }
          isSwiping = false;
          startAutoplay();
        }, {
          passive: true
        });

        startAutoplay();
      });
    </script>
  </section>

  <section class="band cream previous-sponsors-section">
    <style>
      .previous-sponsors-section {
        padding: 60px 0;
      }

      .sponsors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 22px;
        margin-top: 34px;
      }

      .sponsor-logo-card {
        background: #ffffff;
        border: 1px solid var(--line-soft, #ece4d2);
        border-radius: 12px;
        box-shadow: 0 8px 22px rgba(14, 24, 56, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        height: 130px;
        padding: 20px;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
      }

      .sponsor-logo-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(14, 24, 56, 0.12);
      }

      .sponsor-logo-card img {
        max-width: 100%;
        max-height: 72px;
        width: auto;
        object-fit: contain;
        filter: grayscale(100%);
        opacity: 0.75;
        transition: filter 0.25s ease, opacity 0.25s ease;
      }

      .sponsor-logo-card:hover img {
        filter: grayscale(0%);
        opacity: 1;
      }
    </style>

    @php
    $sponsorFiles = [
    'award_sponsor_1.png', 'award_sponsor_2.png', 'award_sponsor_3.png', 'award_sponsor_4.png',
    'award_sponsor_5.png', 'award_sponsor_6.png', 'award_sponsor_7.png', 'award_sponsor_8.png',
    'award_sponsor_9.png', 'award_sponsor_10.png', 'award_sponsor_11.png',
    ];
    $sponsorLogos = array_map(fn($file) => asset('assets/images/awards_sponsors/' . $file), $sponsorFiles);
    @endphp

    <div class="wrap">
      <div class="center" style="margin-bottom:8px">
        <div class="sec-eyebrow">Previous Sponsors</div>
        <h2 class="sec-title">Backed by <span class="ac">industry leaders.</span></h2>
        <p class="sec-intro" style="margin:10px auto 0">Organisations who partnered with us to champion GRC and financial crime prevention excellence.</p>
      </div>

      <div class="sponsors-grid">
        @foreach($sponsorLogos as $index => $logoUrl)
        <div class="sponsor-logo-card">
          <img src="{{ $logoUrl }}" alt="Sponsor Logo {{ $index + 1 }}" loading="lazy" />
        </div>
        @endforeach
      </div>
    </div>
  </section>

  <section class="band white">
    <div class="wrap">
      <div class="sec-eyebrow">Award categories</div>
      <h2 class="sec-title">Excellence recognised across <span class="ac">every sector.</span></h2>
      <div class="grid g4" style="margin-top:30px">
        @foreach(['Organisational Excellence', 'Sector Excellence', 'Individual & Leadership Excellence', 'Solution & Service Provider Excellence', 'Public Sector & Institutional Excellence', 'Media, Education & Advocacy', 'Team Excellence', 'Innovation, Future-Readiness & Distinguished Achievement'] as $category)
        <div class="card">
          <div class="k">{{ sprintf('%02d', $loop->iteration) }}</div>
          <h3>{{ $category }}</h3>
        </div>
        @endforeach
      </div>
      <div class="center" style="margin-top:26px"><a class="btn btn-navy" href="{{ route('award.categories') }}">See All Categories
          →</a></div>
    </div>
  </section>

  <section class="band navy">
    <div class="wrap center">
      <div class="sec-eyebrow">The Judging Panel</div>
      <h2 class="sec-title">Independent, <span class="ac">and visibly so.</span></h2>
      <p class="sec-intro" style="margin:14px auto 0;color:#c2cae0">Judges are selected for relevant expertise,
        professional experience, independence and integrity. They assess nominations against published criteria,
        declare conflicts before assessment, and step aside where a conflict exists.</p>
      <div style="margin-top:26px"><a class="btn btn-gold" href="{{ route('judging_process') }}">See the Judging
          Process →</a></div>
    </div>
  </section>

  <section class="band cream">
    <div class="wrap">
      <div class="sec-eyebrow">Past Honourees</div>
      <h2 class="sec-title">In distinguished <span class="ac">company.</span></h2>
      <div class="grid g4" style="margin-top:28px">
        <div class="card">
          <h3 style="color:var(--gold-deep)">Dr. Ngozi Okonjo-Iweala</h3>
          <p>Lifetime Achievement · 2025</p>
        </div>
        <div class="card">
          <h3 style="color:var(--gold-deep)">Tony Elumelu</h3>
          <p>GRC &amp; FinCrime Influencer · 2025</p>
        </div>
        <div class="card">
          <h3 style="color:var(--gold-deep)">Cecilia Akintomide</h3>
          <p>Governance Leadership · 2025</p>
        </div>
        <div class="card">
          <h3 style="color:var(--gold-deep)">Dr. Gregory Jobome</h3>
          <p>Risk Leadership · 2025</p>
        </div>
      </div>
    </div>
  </section>

  <section class="band white">
    <div class="wrap">
      <div class="sec-eyebrow">Past Winners</div>
      <h2 class="sec-title">Celebrating past <span class="ac">award recipients.</span></h2>
      <p class="sec-intro">Honouring the individuals and organisations recognised across previous editions of the GRC
        &amp; Financial Crime Prevention Awards.</p>

      @php
      $pastWinners = array_slice(array_merge(config('past_winners.africa', []), config('past_winners.europe', [])), 0, 8);
      @endphp

      <div class="honourees-tabs" style="margin-top:32px">
        <div class="honouree-edition">
          <div class="honouree-row">
            @foreach($pastWinners as $winner)
            <div class="honouree-card">
              <img class="honouree-photo" src="{{ asset('assets/images/past_winners/'.$winner['image']) }}"
                alt="{{ $winner['name'] }}">
              <div class="honouree-name">{{ $winner['name'] }}</div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      <div class="center" style="margin-top:26px"><a class="btn btn-navy" href="{{ route('show_past_winners') }}">See
          More Past Winners →</a></div>
    </div>
  </section>

  <section class="band navy">
    <div class="wrap center">
      <div class="sec-eyebrow">Get Involved</div>
      <h2 class="sec-title">Attend. <span class="ac">Partner.</span></h2>
      <p class="sec-intro" style="margin:14px auto 0">Join the Summit as a delegate, speaker or exhibitor, or partner
        with us as a sponsor. Sponsorship does not influence award outcomes.</p>
      <div class="cta-row" style="justify-content:center;margin-top:26px">
        <a class="btn btn-gold" href="{{ route('show_summit') }}">The Summit</a><a class="btn btn-ghost"
          href="{{ route('summit.exhibition') }}">Exhibit</a><a class="btn btn-ghost"
          href="{{ route('show_sponsors') }}">Become a Sponsor</a>
      </div>
    </div>
  </section>



  @include('partials.voter.footer_new_theme')

  <script>
    (function () {
      const slides = document.querySelectorAll('.hero-slide');
      if (slides.length < 2) return;

      let current = 0;
      setInterval(function () {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
      }, 6000);
    })();
  </script>

</body>

</html>