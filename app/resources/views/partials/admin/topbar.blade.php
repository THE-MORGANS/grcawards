@php
    $currentRegion = session('admin_region', 'africa');
    $regions = collect(config('regions', []));
    $adminUser = auth('admin')->user();
    $inProgram = request()->route('award_program') && $currentYear;
@endphp
<header class="adm-top">
    <button type="button" class="adm-menu" data-adm-open aria-label="Open menu" aria-controls="adm-side" aria-expanded="false"><i class="mdi mdi-menu"></i></button>

    <div class="adm-where">
        @if($inProgram)
        <b>{{ $currentYear->name }}</b>
        <span class="adm-tag {{ $currentYear->status ? 'is-on' : '' }}">{{ $currentYear->status ? 'Active' : 'Inactive' }}</span>
        @else
        <b>Awards admin</b>
        @endif
    </div>

    <div class="dropdown">
        <button type="button" class="adm-drop" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Change region">
            <i class="mdi mdi-earth"></i> <span>{{ $regions->firstWhere('key', $currentRegion)['label'] ?? 'Africa' }}</span> <i class="mdi mdi-chevron-down"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            @foreach($regions as $r)
            <a href="{{ route('admin.region.switch', $r['key']) }}" class="dropdown-item {{ $r['key'] === $currentRegion ? 'active' : '' }}">{{ $r['label'] }}</a>
            @endforeach
        </div>
    </div>

    <div class="dropdown">
        <button type="button" class="adm-drop" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Your account">
            <b class="adm-ini">{{ $adminUser->initials }}</b> <span>{{ $adminUser->fullname }}</span> <i class="mdi mdi-chevron-down"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <a href="{{ route('admin.logout') }}" class="dropdown-item"><i class="mdi mdi-logout me-1"></i> Log out</a>
        </div>
    </div>
</header>
