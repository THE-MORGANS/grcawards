@extends('layouts.admin.master')
@section('title', 'Judging sectors')
@section('content')
<div class="adm-head">
    <h1>{{ $category->name }}</h1>
    <p>Judging sectors, award year {{ $currentYear?->year ?? 'not set' }}</p>
</div>

@php
    $categoryHash = Hashids::connection('category')->encode($category->id);
    $openSector = isset($awards) ? (Hashids::connection('sector')->decode(request()->segment(7))[0] ?? null) : null;
@endphp
<div class="adm-picks">
    @foreach ($sectors as $sector)
    <a href="{{ route('admin.load_judging_awards', [request()->segment(3), $categoryHash, Hashids::connection('sector')->encode($sector->id)]) }}" class="{{ $sector->id === $openSector ? 'on' : '' }}">{{ $sector->name }}</a>
    @endforeach
</div>

<div class="card">
    @isset($awards)
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Award</th><th>Description</th><th>Criteria</th></tr></thead>
            <tbody>
                @forelse ($awards as $award)
                <tr>
                    <td><b>{{ $award->name }}</b></td>
                    <td>{{ $award->description }}</td>
                    <td>{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($award->criteria ?? ''))), 300) }}</td>
                </tr>
                @empty
                <tr><td colspan="3">There are no awards in this sector yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @else
    <div class="card-body">Choose a sector above to see its awards.</div>
    @endisset
</div>
@endsection
