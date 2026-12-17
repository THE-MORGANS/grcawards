@php
    $nominationsOpen = \App\Services\CycleWindows::anyOpen('nominations');
    $votingOpen = \App\Services\CycleWindows::anyOpen('voting');
    $upcoming = \App\Services\UpcomingEvents::all();
    // [label, landing page, url patterns that mark it active, links in its column]
    $nav = [
        ['Awards', route('award.categories'), ['the-award/categories', 'the-award/nomination-guidelines', 'the-award/sectors-and-categories', 'code-of-conduct', 'judges/*', 'nominate*', 'vote*', 'login'], array_filter([
            $nominationsOpen ? ['Nominate', route('nominate.region')] : null,
            ['Award categories', route('award.categories')],
            ['Nomination guidelines', route('award.guidelines')],
            ['Judging and scoring', route('judging_process')],
            ['Judging panel', route('judging_process') . '#panel'],
            ['Code of conduct', route('CodeOfConduct')],
            ['Vote', route('vote.index')],
        ])],
        ['Editions', route('regions.index'), ['regional-editions*'], array_map(
            fn ($r) => [$r['label'], route('regions.show', $r['key'])],
            array_values(config('regions', []))
        )],
        ['Summit', route('show_summit'), array_merge(['summit*', 'event*', 'tickets', 'sponsors', 'awards-summit*', 'programme'], array_map(fn ($key) => "{$key}*", array_keys(config('events')))), [
            ['The Summit', route('show_summit')],
            ...array_map(fn ($key, $event) => [$event['label'], route('event.show', $key)], array_keys($upcoming), $upcoming),
            ['Nairobi 2026', route('edition.africa')],
            ['Exhibition', route('summit.exhibition')],
            ['Sponsors & partners', route('show_sponsors')],
        ]],
        ['Winners', route('show_all_winners'), ['the-award/all-winners', 'the-award/top-nominees', 'past-winners', 'winners/*'], [
            ['All winners', route('show_all_winners')],
            ['Past recipients', route('show_past_winners')],
            ['Top 3 finalists', route('show_top_nominees')],
            ['Photo galleries', route('show_press') . '#galleries'],
        ]],
        ['About', route('about_the_award'), ['the-award/about-the-award', 'about/*', 'advisory/*', 'media/*', 'the-award/contact-us', 'others/*'], array_filter([
            ['About the awards', route('about_the_award')],
            ['Vision and values', route('about_the_award') . '#mission'],
            ['History', route('about.history')],
            config('site.founder_page_published') ? ['Our founder', route('about.founder')] : null,
            ['Governing council', route('board_members')],
            ['Global impact', route('about_the_award') . '#impact'],
            ['THE MORGANS', 'https://morgansconsortium.com'],
            ['Press', route('show_press')],
            ['Contact us', route('show_contact')],
            ['FAQs', route('show_faqs')],
        ])],
    ];
@endphp
<div class="sn" id="site-nav">
    <div class="sn-in">
        <a class="sn-logo" href="{{ route('landing.index') }}"><img src="{{ asset('/assets/images/grclogo.png') }}"
                alt="GRC &amp; Financial Crime Prevention Global Awards &amp; Summit, home">
            <span class="sn-name" aria-hidden="true">GRC &amp; Financial Crime Prevention<br>Global Awards &amp; Summit</span></a>
        <nav class="sn-menu" id="site-menu" aria-label="Main">
            <ul class="sn-top">
                @foreach($nav as [$label, $url, $patterns])
                <li><a class="{{ request()->is(...$patterns) ? 'active' : '' }}" href="{{ $url }}">{{ $label }}</a></li>
                @endforeach
            </ul>
            <div class="sn-panel">
                <div class="sn-cols">
                    @foreach($nav as $group)
                    <div>
                        <strong>{{ $group[0] }}</strong>
                        <ul>
                            @foreach($group[3] as [$childLabel, $childUrl])
                            <li><a class="{{ url()->current() === $childUrl ? 'active' : '' }}" href="{{ $childUrl }}">{{ $childLabel }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
            </div>
        </nav>
        @if($nominationsOpen)
        <a class="btn btn-navy btn-sm" href="{{ route('nominate.region') }}">Nominate now</a>
        @elseif($votingOpen)
        <a class="btn btn-navy btn-sm" href="{{ route('vote.index') }}">Vote now</a>
        @else
        <a class="btn btn-navy btn-sm" href="{{ route('award.categories') }}">Award categories</a>
        @endif
        <button type="button" class="sn-toggle" aria-expanded="false" aria-controls="site-menu">Menu</button>
    </div>
</div>
<script>
    (function () {
        var nav = document.getElementById('site-nav');
        var toggle = nav.querySelector('.sn-toggle');
        function setOpen(open) {
            nav.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open);
            toggle.textContent = open ? 'Close' : 'Menu';
        }
        toggle.addEventListener('click', function () {
            nav.classList.remove('closed');
            setOpen(!nav.classList.contains('open'));
        });
        // Anchor links stay on the page, so the menu has to close itself.
        nav.querySelector('.sn-panel').addEventListener('click', function (e) {
            if (e.target.closest('a')) { setOpen(false); nav.classList.add('closed'); }
        });
        nav.addEventListener('mouseleave', function () { nav.classList.remove('closed'); });
        nav.addEventListener('focusin', function (e) { if (e.target.closest('.sn-top')) nav.classList.remove('closed'); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { setOpen(false); nav.classList.add('closed'); }
        });
        // Touch screens have no hover: the first tap on a heading opens the menu, the second follows it.
        var armed = null;
        nav.querySelectorAll('.sn-top a').forEach(function (a) {
            var touch = false;
            a.addEventListener('pointerdown', function (e) { touch = e.pointerType === 'touch'; });
            a.addEventListener('click', function (e) {
                if (touch && armed !== a) { e.preventDefault(); nav.classList.remove('closed'); armed = a; a.focus(); }
            });
        });
    })();
</script>
