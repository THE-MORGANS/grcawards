@extends('layouts.admin.master')
@section('title', 'Judging results')
@section('content')
<div class="adm-head">
    <h1>{{ $category->name }}</h1>
    <p>Judging results, award year {{ $currentYear?->year ?? 'not set' }}</p>
</div>

@php
    $categoryHash = Hashids::connection('category')->encode($category->id);
    $openSector = isset($awards) ? (Hashids::connection('sector')->decode(request()->segment(7))[0] ?? null) : null;
@endphp
<div class="adm-picks">
    @foreach ($sectors as $sector)
    <a href="{{ route('admin.load_judge_awards_results', [request()->segment(3), $categoryHash, Hashids::connection('sector')->encode($sector->id)]) }}" class="{{ $sector->id === $openSector ? 'on' : '' }}">{{ $sector->name }}</a>
    @endforeach
</div>

<div class="card">
    @isset($awards)
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Award</th><th>Description</th><th>Result</th></tr></thead>
            <tbody>
                @forelse ($awards as $award)
                <tr>
                    <td><b>{{ $award->name }}</b></td>
                    <td>{{ $award->description }}</td>
                    <td><a href="{{ route('admin.view_nominess_awards_results', [request()->segment(3), Hashids::connection('award')->encode($award->id)]) }}" class="btn btn-sm btn-primary">View result</a></td>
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
