<!DOCTYPE html>
<html lang="en">
@section('title', 'Hall of Fame')

<head>
  @include('partials.voter.head')

  <link rel="stylesheet" href="{{ asset('assets/css/new_theme_design.css') }}?v=2">
  <link rel="stylesheet" href="{{ asset('assets/css/categories_new_theme.css') }}?v=2">
  <link rel="stylesheet" href="{{ asset('assets/css/top_nominees_new_theme.css') }}?v=2">
  <link rel="stylesheet" href="{{ asset('assets/css/all_winners_new_theme.css') }}?v=2">
</head>

<body>

  @include('partials.voter.preloader')
  @include('partials.voter.topbar_new_theme')

  <header class="page-hero">
    <div class="wrap">
      <div class="crumb"><a href="{{ route('landing.index') }}">Home</a> · Hall of Fame</div>
      <h1>Hall of Fame <span class="ac">&amp; historical archive.</span></h1>
      <p>Celebrating the individuals, organisations, teams and institutions recognised throughout the history of the
        awards. Award titles are shown as originally presented.</p>
      <div class="cta-row" style="margin-top:20px"><a class="btn btn-gold" href="{{ route('show_past_winners') }}">Past Recipients</a><a
          class="btn btn-ghost" href="{{ route('show_press') }}">Media &amp; Galleries</a></div>
    </div>
  </header>

  <section class="band white">
    <div class="wrap">
      <div class="sec-eyebrow">Award Archive</div>
      <h2 class="sec-title">Winners by <span class="ac">edition.</span></h2>

      @php $anyLive2026 = collect($liveRegions)->contains(fn ($r) => !empty($r['categories'])); @endphp

      @if(!$anyLive2026)
        <div class="tn-note">
          <span class="ico">🏆</span>
          <span><b>The 2026 edition is still in judging.</b> Winners for this year are revealed for the first time
            live at the Gala, then published here once the event closes.</span>
        </div>
      @endif

      <div class="tn-region-tabs" role="tablist">
        <button type="button" class="tn-region-tab active" data-region-tab="2026" role="tab" aria-selected="true"
          onclick="switchYear(event, '2026')">2026</button>
        @foreach($years as $year => $categories)
          <button type="button" class="tn-region-tab" data-region-tab="{{ $year }}" role="tab"
            aria-selected="false" onclick="switchYear(event, '{{ $year }}')">{{ $year }}</button>
        @endforeach
      </div>

      <div class="tn-region-panel active" data-region-panel="2026">
        @if(!$anyLive2026)
          <div class="aw-pending">
            <span class="em">🎖️</span>
            Winners for the 2026 edition will be published here once they've been revealed at the Gala on
            20 November 2026.
            <br><br>
            <a class="btn btn-gold" href="{{ route('show_top_nominees') }}">See this year's finalists →</a>
          </div>
        @else
          <div class="aw-sub-tabs" role="tablist">
            @foreach($liveRegions as $region)
              <button type="button" class="aw-sub-tab {{ $loop->first ? 'active' : '' }}"
                data-live-region-tab="{{ $region['key'] }}" role="tab"
                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                onclick="switchLiveRegion(event, '{{ $region['key'] }}')">{{ $region['label'] }}</button>
            @endforeach
          </div>

          @foreach($liveRegions as $region)
            <div class="aw-sub-panel {{ $loop->first ? 'active' : '' }}" data-live-region-panel="{{ $region['key'] }}">
              @if(empty($region['categories']))
                <p class="no-nominees" style="margin-top:20px">
                  Results for {{ $region['label'] }} will appear here once scoring is available.
                </p>
              @else
                @include('contents.voter.partials._winners_categories', ['year' => '2026-' . $region['key'], 'categories' => $region['categories']])
              @endif
            </div>
          @endforeach
        @endif
      </div>

      @foreach($years as $year => $categories)
        <div class="tn-region-panel" data-region-panel="{{ $year }}">
          @include('contents.voter.partials._winners_categories', ['year' => $year, 'categories' => $categories])
        </div>
      @endforeach
    </div>
  </section>

  <section class="band cream">
    <div class="wrap">
      <div class="callout navy"
        style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px">
        <div>
          <h3 style="color:#fff">Want to be on this list next?</h3>
          <p style="color:#d3d9e8;font-size:14px">See the award categories and how to enter.</p>
        </div>
        <a class="btn btn-gold" href="{{ route('award.categories') }}">Explore the Awards →</a>
      </div>
    </div>
  </section>

  @include('partials.voter.footer_new_theme')

  @include('partials.voter.scripts')

  <script>
    function switchYear(event, key) {
      if (event) event.preventDefault();

      document.querySelectorAll('.tn-region-tab').forEach(tab => {
        const isMatch = tab.getAttribute('data-region-tab') === key;
        tab.classList.toggle('active', isMatch);
        tab.setAttribute('aria-selected', isMatch ? 'true' : 'false');
      });

      document.querySelectorAll('.tn-region-panel').forEach(panel => {
        panel.classList.toggle('active', panel.getAttribute('data-region-panel') === key);
      });
    }

    function switchLiveRegion(event, key) {
      if (event) event.preventDefault();

      document.querySelectorAll('.aw-sub-tab').forEach(tab => {
        const isMatch = tab.getAttribute('data-live-region-tab') === key;
        tab.classList.toggle('active', isMatch);
        tab.setAttribute('aria-selected', isMatch ? 'true' : 'false');
      });

      document.querySelectorAll('.aw-sub-panel').forEach(panel => {
        panel.classList.toggle('active', panel.getAttribute('data-live-region-panel') === key);
      });
    }

    function toggleAwCatAccordion(event, header) {
      if (event) event.preventDefault();
      const item = header.parentElement;
      const isOpen = item.classList.contains('active');

      if (isOpen) {
        item.classList.remove('active');
        header.setAttribute('aria-expanded', 'false');
      } else {
        item.classList.add('active');
        header.setAttribute('aria-expanded', 'true');
        requestAnimationFrame(() => {
          header.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
      }
    }
  </script>

</body>

</html>
