@php
    $nominationsOpen = \App\Services\CycleWindows::anyOpen('nominations');
    $votingOpen = \App\Services\CycleWindows::anyOpen('voting');
    $nav = [
        ['Home', route('landing.index'), ['/'], []],
        ['About Us', route('about_the_award'), ['the-award/about-the-award', 'about/*', 'advisory/*'], array_filter([
            ['About the Awards', route('about_the_award')],
            ['Vision, Mission & Values', route('about_the_award') . '#mission'],
            ['History & Journey', route('about.history')],
            config('site.founder_page_published') ? ['Our Founder', route('about.founder')] : null,
            ['Advisory Governing Council', route('board_members')],
            ['Our Global Impact', route('about_the_award') . '#impact'],
            ['THE MORGANS Consortium', 'https://morgansconsortium.com'],
        ])],
        ['Regional Editions', route('regions.index'), ['regional-editions*'], array_map(
            fn ($r) => [$r['label'], route('regions.show', $r['key'])],
            config('regions', [])
        )],
        ['The Awards', route('award.categories'), ['the-award/categories', 'the-award/nomination-guidelines', 'code-of-conduct'], [
            ['Award Categories', route('award.categories')],
            ['Nomination Guidelines', route('award.guidelines')],
            ['Code of Conduct', route('CodeOfConduct')],
        ]],
        ['Judges & Assessment', route('judging_process'), ['judges/*'], [
            ['Awards Process & Scoring', route('judging_process')],
            ['Judging Panel', route('judging_process') . '#panel'],
        ]],
        ['Nominees & Voting', route('show_top_nominees'), ['the-award/top-nominees', 'nominate*', 'vote*', 'login'], array_filter([
            $nominationsOpen ? ['Nominate', route('nominate.region')] : null,
            ['Top 3 Finalists', route('show_top_nominees')],
            ['Vote', route('vote.index')],
        ])],
        ['Summits & Exhibitions', route('show_summit'), ['summit*', 'event*', 'tickets'], [
            ['The Summit', route('show_summit')],
            ['Exhibition', route('summit.exhibition')],
            ['Nairobi 2026', route('edition.africa')],
        ]],
        ['Sponsors & Partners', route('show_sponsors'), ['sponsors'], []],
        ['Hall of Fame', route('show_all_winners'), ['the-award/all-winners', 'past-winners'], [
            ['All Winners', route('show_all_winners')],
            ['Past Recipients', route('show_past_winners')],
        ]],
        ['Media Centre', route('show_press'), ['media/*'], [
            ['Press Coverage', route('show_press')],
            ['Photo Galleries', route('show_press') . '#galleries'],
        ]],
        ['Contact Us', route('show_contact'), ['the-award/contact-us', 'others/*'], [
            ['Contact Us', route('show_contact')],
            ['FAQs', route('show_faqs')],
        ]],
    ];
@endphp
<div class="nav">
    <div class="nav-in">
        <a class="nav-logo" href="{{ route('landing.index') }}"><img src="{{ asset('/assets/images/grclogo.png') }}"
                alt="GRC &amp; Financial Crime Prevention Global Awards &amp; Summit"></a>
        <input type="checkbox" id="nav-check"><label class="nav-toggle" for="nav-check"
            aria-label="Menu"><span></span><span></span><span></span></label>
        <ul class="nav-links">
            @foreach($nav as [$label, $url, $patterns, $children])
            <li class="{{ $children ? 'has-drop' : '' }}">
                <a class="{{ request()->is(...$patterns) ? 'active' : '' }}" href="{{ $url }}">{{ $label }}</a>
                @if($children)
                <ul class="drop">
                    @foreach($children as [$childLabel, $childUrl])
                    <li><a class="{{ url()->current() === $childUrl ? 'active' : '' }}" href="{{ $childUrl }}">{{ $childLabel }}</a></li>
                    @endforeach
                </ul>
                @endif
            </li>
            @endforeach
        </ul>
        <div class="nav-cta">
            @if($nominationsOpen)
            <a class="btn btn-crimson btn-sm" href="{{ route('nominate.region') }}">Nominate Now</a>
            @elseif($votingOpen)
            <a class="btn btn-crimson btn-sm" href="{{ route('vote.index') }}">Vote Now</a>
            @else
            <a class="btn btn-crimson btn-sm" href="{{ route('vote.index') }}">Voting Closed</a>
            @endif
        </div>
    </div>
</div>
