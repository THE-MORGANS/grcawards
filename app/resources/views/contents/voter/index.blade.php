<!DOCTYPE html>
<html lang="en">
@section('title', 'Home')

<head>
  @include('partials.voter.head')

  <link rel="stylesheet" href="{{ asset('assets/css/events.css') }}?v=2">
  <link rel="stylesheet" href="{{ asset('assets/css/new_theme_design.css') }}?v=2">
</head>

<body>

  @include('partials.voter.preloader')
  @include('partials.voter.topbar_new_theme')

  @php
  $photo = fn ($n) => asset("assets/images/past_events/event{$n}.jpeg");
  $categories = ['Organisational Excellence', 'Sector Excellence', 'Individual & Leadership Excellence', 'Solution & Service Provider Excellence', 'Public Sector & Institutional Excellence', 'Media, Education & Advocacy', 'Team Excellence', 'Innovation, Future-Readiness & Distinguished Achievement'];
  $honourees = [
    ['Dr. Ngozi Okonjo-Iweala', 'Lifetime Achievement, 2025'],
    ['Tony Elumelu', 'GRC & FinCrime Influencer, 2025'],
    ['Cecilia Akintomide', 'Governance Leadership, 2025'],
    ['Dr. Gregory Jobome', 'Risk Leadership, 2025'],
  ];
  $pastWinners = array_slice(array_merge(config('past_winners.africa', []), config('past_winners.europe', [])), 0, 8);
  @endphp

  <header class="home-hero">
    <div class="wrap home-hero-text">
      <h1>Recognising the standard others are measured by</h1>
      <p>Global awards for governance, risk, compliance and financial crime prevention, judged independently against
        published criteria.</p>
      <div class="cta-row">
        @if(\App\Services\CycleWindows::anyOpen('nominations'))
        <a class="btn btn-gold" href="{{ route('nominate.region') }}">Nominate now</a>
        <a class="btn btn-ghost" href="{{ route('award.categories') }}">Award categories</a>
        @else
        <a class="btn btn-gold" href="{{ route('award.categories') }}">Award categories</a>
        <a class="btn btn-ghost" href="{{ route('show_all_winners') }}">See the winners</a>
        @endif
      </div>
    </div>
    {{-- Photo wall: [event photo number, which part of it to keep in view]. Each column is printed
         twice so it can scroll round without a visible join. --}}
    <div class="home-wall" id="home-wall" aria-hidden="true">
      @foreach([
        [[13, '50% 15%'], [17, '30% 30%'], [7, '50% 50%'], [9, '62% 50%'], [6, '30% 50%']],
        [[10, '50% 35%'], [14, '40% 50%'], [5, '25% 50%'], [2, '58% 50%'], [4, '52% 50%']],
        [[15, '64% 30%'], [11, '20% 40%'], [12, '92% 40%'], [16, '68% 30%'], [8, '52% 50%']],
      ] as $column)
      <div>
        @foreach(array_merge($column, $column) as [$n, $focus])
        <img src="{{ $photo($n) }}" alt="" style="object-position:{{ $focus }}">
        @endforeach
      </div>
      @endforeach
    </div>
    <button type="button" class="home-wall-pause" aria-pressed="false" aria-label="Pause the moving photos">
      <svg class="is-playing" width="14" height="16" fill="currentColor" aria-hidden="true"><path d="M0 0h5v16H0zM9 0h5v16H9z" /></svg>
      <svg class="is-paused" width="14" height="16" fill="currentColor" aria-hidden="true"><path d="M0 0l14 8-14 8z" /></svg>
    </button>
    <script>
      (function () {
        var button = document.querySelector('.home-wall-pause');
        button.addEventListener('click', function () {
          button.setAttribute('aria-pressed', document.getElementById('home-wall').classList.toggle('paused'));
        });
      })();
    </script>
  </header>

  @include('partials.voter.upcoming_events')

  <section class="band white">
    <div class="wrap home-split">
      <h2 class="sec-title">Four regional editions</h2>
      <ul class="home-rows">
        @foreach(config('regions') as $region)
        <li><a href="{{ route('regions.show', $region['key']) }}">{{ $region['label'] }}
            <svg width="26" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M0 9h24M16 1l8 8-8 8" /></svg></a></li>
        @endforeach
      </ul>
    </div>
  </section>

  <section class="band cream">
    <div class="wrap home-split">
      <div>
        <h2 class="sec-title">Eight award categories</h2>
        <p class="sec-intro">Up to 30 awards per regional edition, across financial and non-financial industries.</p>
        <a class="btn btn-navy home-more" href="{{ route('award.categories') }}">See all categories</a>
      </div>
      <ul class="home-rows">
        @foreach($categories as $category)
        <li><span>{{ $category }}</span></li>
        @endforeach
      </ul>
    </div>
  </section>

  <section class="home-judges">
    <img src="{{ $photo(12) }}" alt="Award recipients on stage at a previous ceremony" loading="lazy">
    <div>
      <h2 class="sec-title">Independent judges</h2>
      <p>Judges are selected for relevant expertise, professional experience, independence and integrity. They assess
        nominations against published criteria, declare conflicts before assessment, and step aside where a conflict
        exists.</p>
      <a class="btn btn-gold" href="{{ route('judging_process') }}">See the judging process</a>
    </div>
  </section>

  <section class="band white">
    <div class="wrap">
      <h2 class="sec-title">Past honourees</h2>
      <div class="home-names">
        @foreach($honourees as [$name, $award])
        <div>
          <h3>{{ $name }}</h3>
          <p>{{ $award }}</p>
        </div>
        @endforeach
      </div>

      <h2 class="sec-title home-sub">Past winners</h2>
      <div class="home-logos">
        @foreach($pastWinners as $winner)
        <img src="{{ asset('assets/images/past_winners/'.$winner['image']) }}" alt="{{ $winner['name'] }}" loading="lazy">
        @endforeach
      </div>
      <a class="btn btn-navy home-more" href="{{ route('show_past_winners') }}">More past winners</a>
    </div>
  </section>

  <section class="band cream">
    <div class="wrap home-split">
      <h2 class="sec-title">About the awards</h2>
      <div>
        <p class="sec-intro" style="margin-top:0">The awards celebrate those who go beyond minimum regulatory
          requirements to establish meaningful standards of excellence, deliver measurable results and contribute
          positively to their organisations, industries and society.</p>
        <p class="sec-intro">Powered by THE MORGANS Consortium, the platform brings together business leaders,
          regulators, government institutions, financial institutions, technology innovators, law enforcement agencies
          and academics from across the world.</p>
        <a class="btn btn-navy home-more" href="{{ route('about_the_award') }}">About the awards</a>
      </div>
    </div>
  </section>

  <section class="band white">
    <div class="wrap">
      <h2 class="sec-title">From previous editions</h2>
      <div class="home-strip" tabindex="0" role="region" aria-label="Photos from previous editions">
        @foreach(array_slice(config('photo_galleries.2026.photos'), 0, 8) as $file => $alt)
        <img src="{{ asset("assets/images/galleries/nairobi_2026/{$file}") }}" alt="{{ $alt }}" style="aspect-ratio:3/2;object-fit:cover" loading="lazy">
        @endforeach
        @foreach([7, 14, 10, 15, 4, 11, 16, 13, 1, 5, 8, 9, 2, 6, 3] as $n)
        <img src="{{ $photo($n) }}" alt="Previous awards and summit, photo {{ $loop->iteration }}" loading="lazy">
        @endforeach
      </div>
      <a class="btn btn-navy home-more" href="{{ route('show_pictures_categories') }}">See all photos</a>

      <h2 class="sec-title home-sub">Previous sponsors</h2>
      <div class="home-logos six">
        @for($n = 1; $n <= 11; $n++)
        <img src="{{ asset("assets/images/awards_sponsors/award_sponsor_{$n}.png") }}" alt="Previous sponsor {{ $n }}" loading="lazy">
        @endfor
      </div>
    </div>
  </section>

  <section class="band navy home-end">
    <div class="wrap">
      <div>
        <h2 class="sec-title">Attend or partner with us</h2>
        <p class="sec-intro">Join the Summit as a delegate, speaker or exhibitor, or partner with us as a sponsor.
          Sponsorship does not influence award outcomes.</p>
      </div>
      <div class="cta-row">
        <a class="btn btn-gold" href="{{ route('show_summit') }}">The Summit</a>
        <a class="btn btn-ghost" href="{{ route('summit.exhibition') }}">Exhibit</a>
        <a class="btn btn-ghost" href="{{ route('show_sponsors') }}">Become a sponsor</a>
      </div>
    </div>
  </section>

  @include('partials.voter.footer_new_theme')

</body>

</html>
