@php
    $adminUser = auth('admin')->user();
    $isSuper = (int) $adminUser->role_id === 1;
    $isJudge = (int) $adminUser->role_id === 3;

    // Pages outside a programme (image upload) link to the newest active one.
    $hash = request()->route('award_program');
    if (!$hash && ($fallback = \App\Models\AwardProgram::orderByDesc('status')->orderByDesc('year')->first())) {
        $hash = \Vinkla\Hashids\Facades\Hashids::connection('awardProgram')->encode($fallback->id);
    }

    // [label, icon, url, route-name patterns that mark it as current]
    $link = fn ($label, $icon, $route, $active = null) => [$label, $icon, route($route, $hash), (array) ($active ?? $route)];
    $menu = [];

    if ($hash) {
        $menu[''] = [$link('Dashboard', 'view-dashboard-outline', 'award.program')];

        if ($isSuper) {
            $menu['Judging'] = [
                $link('Judge nominees', 'scale-balance', 'admin.top_nominees'),
                $link('Judging criteria', 'clipboard-text-search-outline', 'admin.load_judging_category_page', 'admin.load_judging_*'),
                $link('Judges', 'account-group-outline', 'admin.get_judges'),
                $link('Judge feedback', 'comment-quote-outline', 'admin.judge_feedback.index', 'admin.judge_feedback.*'),
                $link('Audit log', 'history', 'admin.audit_logs'),
            ];
            $menu['Results'] = [
                $link('Public votes', 'vote-outline', 'admin.get_cat_sec', ['admin.get_cat_sec', 'admin.get_sectors_awards']),
                $link('Judges’ scores', 'star-outline', 'admin.judges_votes_results', 'admin.judges_votes_results*'),
                $link('Award winners', 'trophy-outline', 'admin.winners', 'admin.winners*'),
                $link('Summary report', 'chart-box-outline', 'admin.vote_summary'),
            ];
            $menu['Set-up'] = [
                $link('Categories', 'shape-outline', 'admin.show_categories'),
                $link('Sectors', 'layers-outline', 'admin.show_sectors'),
                $link('Awards', 'medal-outline', 'admin.show_awards'),
            ];
            $menu['People'] = [
                $link('Nominations', 'account-check-outline', 'admin.nominations.index', 'admin.nominations.*'),
                $link('Ticket sales', 'ticket-confirmation-outline', 'admin.ticket_sales'),
                ['Malawi 2027 enquiries', 'calendar-star', route('admin.event_enquiries'), ['admin.event_enquiries']],
                $link('Summit registrations', 'format-list-bulleted', 'admin.ShowRegisteredUsers'),
            ];
            $menu['Tools'] = [
                $link('Send email', 'email-outline', 'admin.emailPage'),
                ['Upload images', 'image-outline', route('admin.UploadFile'), ['admin.UploadFile']],
            ];
        }

        if ($isJudge) {
            $menu['Judging'] = [
                $link('Judge nominees', 'scale-balance', 'admin.top_nominees'),
                $link('Feedback survey', 'clipboard-text-search-outline', 'admin.judge_feedback_survey'),
            ];
        }
    }
@endphp
<aside class="adm-side" id="adm-side" aria-label="Admin menu">
    <div class="adm-brand">
        <a href="{{ route('award.programs') }}">
            <img src="{{ asset('assets/images/grclogo.png') }}" alt="" width="44" height="44">
            <span>GRC &amp; FinCrime<br>Prevention Awards</span>
        </a>
        <button type="button" class="adm-x" data-adm-close aria-label="Close menu"><i class="mdi mdi-close"></i></button>
    </div>
    <nav>
        <a href="{{ route('award.programs') }}" @if(request()->routeIs('award.programs')) class="on" aria-current="page" @endif><i class="mdi mdi-library"></i> All programmes</a>
        @foreach($menu as $group => $items)
            @if($group !== '')<h2>{{ $group }}</h2>@endif
            @foreach($items as [$label, $icon, $url, $active])
            <a href="{{ $url }}" @if(request()->routeIs(...$active)) class="on" aria-current="page" @endif><i class="mdi mdi-{{ $icon }}"></i> {{ $label }}</a>
            @endforeach
        @endforeach
    </nav>
</aside>
<div class="adm-shade" data-adm-close></div>
