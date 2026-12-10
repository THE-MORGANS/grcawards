
@extends('layouts.admin.master')

@section('title', 'Public vote results')

@section('style')
<style>
    .sa-header-card {
        border: none;
        border-radius: 0;
        background: #000000;
        color: #fff;
        overflow: hidden;
        position: relative;
    }
    .sa-header-card::after {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 220px;
        height: 220px;
        border-radius: 0;
        background: rgba(224,181,91,0.32);
    }
    .sa-back-link {
        font-size: 12.5px;
        color: rgba(255,255,255,.65);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 12px;
        transition: color .15s ease;
    }
    .sa-back-link:hover {
        color: #fff;
    }
    .sa-category-name {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
        position: relative;
        z-index: 2;
    }
    .sa-category-desc {
        color: rgba(255,255,255,.65);
        font-size: 13.5px;
        max-width: 640px;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
    }
    .sa-stats {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }
    .sa-stat {
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 0;
        padding: 12px 18px;
        min-width: 110px;
        text-align: center;
    }
    .sa-stat .val {
        font-size: 22px;
        font-weight: 700;
        line-height: 1;
        color: #fff;
    }
    .sa-stat .lbl {
        font-size: 10.5px;
        
        
        color: rgba(255,255,255,.55);
        margin-top: 4px;
    }
    .sa-stat.is-votes .val {
        color: #1f7a4d;
    }
    .sa-export-btn {
        position: relative;
        z-index: 2;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.18);
        color: #fff;
        font-size: 12.5px;
        font-weight: 600;
        border-radius: 0;
        padding: 7px 16px;
        transition: background .15s ease;
    }
    .sa-export-btn:hover {
        background: rgba(255,255,255,.18);
        color: #fff;
    }

    /* Sector pills */
    .sa-sector-tabs {
        border: none;
        gap: 8px;
        flex-wrap: wrap;
    }
    .sa-sector-tabs .nav-link {
        border-radius: 0 !important;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        color: #5c5443;
        background: #e4ddcd;
        border: 1px solid transparent;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all .15s ease;
    }
    .sa-sector-tabs .nav-link .badge {
        background: rgba(108,117,125,.15);
        color: #5c5443;
        font-weight: 700;
    }
    .sa-sector-tabs .nav-link.active {
        background: #8a5c05;
        color: #fff;
    }
    .sa-sector-tabs .nav-link.active .badge {
        background: rgba(255,255,255,.22);
        color: #fff;
    }
    .sa-sector-tabs .nav-link:not(.active):hover {
        background: #e4ddcd;
        color: #1a1a1a;
    }

    /* Award cards */
    .award-card {
        height: 100%;
        width: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid #e4ddcd;
        border-radius: 0;
        padding: 20px;
        background: #fff;
    }
    .award-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
    }
    .award-card-title {
        font-size: 15.5px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
        line-height: 1.35;
    }
    .award-card-votes {
        white-space: nowrap;
        flex-shrink: 0;
    }
    .award-card-actions {
        margin-bottom: 14px;
    }
    .award-card-actions .btn {
        border-radius: 0;
        font-size: 12px;
    }

    /* Nominee leaderboard */
    .nominee-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .nominee-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 0;
        background: #faf7f0;
        transition: background .15s ease;
    }
    .nominee-row:hover {
        background: #e4ddcd;
    }
    .nominee-row.rank-1 {
        background: rgba(224,181,91,.08);
    }
    .nominee-row.rank-2 {
        background: rgba(224,181,91,.10);
    }
    .nominee-row.rank-3 {
        background: rgba(224,181,91,.08);
    }
    .nominee-rank {
        flex-shrink: 0;
        width: 24px;
        height: 24px;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: #5c5443;
        background: #e4ddcd;
    }
    .nominee-row.rank-1 .nominee-rank {
        background: #e0b55b;
        color: #000;
    }
    .nominee-row.rank-2 .nominee-rank {
        background: #5c5443;
        color: #fff;
    }
    .nominee-row.rank-3 .nominee-rank {
        background: #e0b55b;
        color: #000;
    }
    .nominee-info {
        flex: 1 1 auto;
        min-width: 0;
    }
    .nominee-name {
        font-size: 13px;
        font-weight: 600;
        color: #1a1a1a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .nominee-bar-track {
        height: 5px;
        border-radius: 0;
        background: #e4ddcd;
        margin-top: 5px;
        overflow: hidden;
    }
    .nominee-bar-fill {
        height: 100%;
        border-radius: 0;
        background: #8a5c05;
    }
    .nominee-row.rank-1 .nominee-bar-fill {
        background: #e0b55b;
    }
    .nominee-row.rank-2 .nominee-bar-fill {
        background: #5c5443;
    }
    .nominee-row.rank-3 .nominee-bar-fill {
        background: #e0b55b;
    }
    .nominee-votes {
        flex-shrink: 0;
        font-size: 12.5px;
        font-weight: 700;
        color: #1a1a1a;
        min-width: 66px;
        text-align: right;
    }
    .nominee-votes small {
        font-weight: 500;
        color: #5c5443;
        font-size: 10.5px;
    }
</style>
@endsection

@section('content')
<div class="container">
    <!-- start page title -->
    <div class="adm-head">
        <h1>Public vote results</h1>
        <p>Award year {{ $currentYear?->year ?? 'not set' }}</p>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card sa-header-card mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <a href="{{route('admin.get_cat_sec', ['award_program'=>$award_program])}}" class="sa-back-link">
                                <i class="mdi mdi-arrow-left"></i> Back to Categories
                            </a>
                            <h2 class="sa-category-name">{{$category->name}}</h2>
                            <p class="sa-category-desc">{{$category->description}}</p>
                        </div>
                        <div class="col-lg-4">
                            <div class="d-flex justify-content-lg-end mb-3">
                                <a href="{{route('admin.export_sectors_awards', ['award_program'=>$award_program, 'category'=>request()->segment(6)])}}" class="btn btn-sm sa-export-btn">
                                    <i class="mdi mdi-file-download-outline me-1"></i> Export Data
                                </a>
                            </div>
                            <div class="sa-stats justify-content-lg-end">
                                <div class="sa-stat is-votes">
                                    <div class="val">{{$category_total}}</div>
                                    <div class="lbl">Total Votes</div>
                                </div>
                                <div class="sa-stat">
                                    <div class="val">{{$sectors->count()}}</div>
                                    <div class="lbl">Sectors</div>
                                </div>
                                <div class="sa-stat">
                                    <div class="val">{{$sectors->flatMap->awards->count()}}</div>
                                    <div class="lbl">Awards</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Sector Pills -->
                    <ul class="nav sa-sector-tabs mb-4">
                        @foreach($sectors as $sector)
                        <li class="nav-item">
                            <a href="#sector{{$sector->hashid}}" data-bs-toggle="tab" aria-expanded="{{$loop->iteration==1?'true':'false'}}" class="nav-link {{$loop->iteration==1?'active':''}}">
                                {{$sector->name}} <span class="badge">{{$sector_totals[$sector->id] ?? 0}}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>

                    <!-- Sector Tab Content -->
                    <div class="tab-content">
                        @foreach($sectors as $sector)
                        <div class="tab-pane show {{$loop->iteration==1 ?'active' : ''}}" id="sector{{$sector->hashid}}">
                            <div class="row">
                                @foreach($sector->awards as $award)
                                @php
                                    $awardNominees = $nominees->filter(function ($nominee) use ($award) {
                                        return in_array($award->id, json_decode($nominee->award_ids)) && $award->sector_id == $nominee->sector_id;
                                    })->sortByDesc(function ($nominee) use ($award, $big_votes) {
                                        return $big_votes[$nominee->id][$award->id] ?? 0;
                                    })->values();
                                    $maxAwardVotes = $awardNominees->isNotEmpty() ? ($big_votes[$awardNominees->first()->id][$award->id] ?? 0) : 0;
                                @endphp
                                <div class="col-lg-6 mb-4 d-flex">
                                    <div class="award-card">
                                        <div class="award-card-header">
                                            <h5 class="award-card-title">{{$award->name}}</h5>
                                            <span class="badge badge-outline-success award-card-votes" style="padding:4px 8px; font-size:12px;">{{$award_totals[$award->id] ?? 0}} Votes</span>
                                        </div>

                                        <div class="award-card-actions">
                                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#awardDetails{{$award->id}}" class="btn btn-sm btn-outline-secondary">
                                                <i class="mdi mdi-information-outline me-1"></i> Description &amp; Criteria
                                            </a>
                                        </div>

                                        <div class="nominee-list">
                                            @forelse($awardNominees as $nominee)
                                            @php
                                                $voteCount = $big_votes[$nominee->id][$award->id] ?? 0;
                                                $pct = $maxAwardVotes > 0 ? round(($voteCount / $maxAwardVotes) * 100) : 0;
                                                $rank = $loop->iteration;
                                            @endphp
                                            <div class="nominee-row {{ $rank <= 3 ? 'rank-'.$rank : '' }}">
                                                <div class="nominee-rank">{{ $rank }}</div>
                                                <div class="nominee-info">
                                                    <div class="nominee-name" title="{{$nominee->name}}">{{$nominee->name}}</div>
                                                    <div class="nominee-bar-track">
                                                        <div class="nominee-bar-fill" style="width: {{ $pct }}%"></div>
                                                    </div>
                                                </div>
                                                <div class="nominee-votes">{{ $voteCount }} <small>votes</small></div>
                                            </div>
                                            @empty
                                            <p class="text-muted mb-0" style="font-size:13px;">No nominees in this award yet.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div> <!-- end col -->
                                @endforeach
                            </div> <!-- end row-->
                        </div>
                        @endforeach
                    </div> <!-- end tab content-->
                </div> <!-- end card-body-->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
</div>

<!-- Award Description & Criteria Modals -->
@foreach($sectors as $sector)
    @foreach($sector->awards as $award)
        <div class="modal fade" id="awardDetails{{$award->id}}" tabindex="-1" aria-labelledby="awardDetailsLabel{{$award->id}}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="awardDetailsLabel{{$award->id}}">{{$award->name}}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5>Description:</h5>
                        <p>{{$award->description}}</p>

                        <h5>Criteria:</h5>
                        <div>{!! $award->criteria !!}</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endforeach
@endsection
