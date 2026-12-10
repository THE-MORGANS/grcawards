@extends('layouts.admin.master')

@section('title', 'Top Nominees')

@section('style')
<link href="{{asset('assets/css/nominees_redesign.css')}}" rel="stylesheet" type="text/css" />
<style>
    .cat-card { margin-bottom: 1.5rem; }
    .cat-card .card-header {
        background: #f7f8fc; border-bottom: 1px solid #eef2f7; padding: 14px 20px;
        display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    }
    .cat-card .card-header h5 { margin: 0; font-size: 15px; font-weight: 700; color: #313a46; }
    .view-criteria-btn { border-radius: 30px; font-size: 12px; flex-shrink: 0; }
    .nominee-links { display: flex; align-items: center; gap: 10px; margin-top: 3px; flex-wrap: wrap; }
    .view-criteria-link {
        display: inline-flex; align-items: center; gap: 3px; border: none; background: none; padding: 0;
        font-size: 11px; font-weight: 600; color: #727cf5;
    }
    .view-criteria-link:hover { text-decoration: underline; }
    .view-criteria-link i { font-size: 12px; }
    .view-criteria-link.has-evidence { color: #0acf97; }

    /* Evidence modal */
    .evidence-item { padding-bottom: 18px; margin-bottom: 18px; border-bottom: 1px solid #eef2f7; }
    .evidence-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .evidence-item-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 8px; }
    .evidence-item-head h5 { font-size: 14px; font-weight: 700; color: #313a46; margin: 0; }
    .evidence-weight {
        background: rgba(114,124,245,.1); color: #727cf5; font-size: 11px; font-weight: 700;
        padding: 2px 9px; border-radius: 30px; flex-shrink: 0;
    }
    .evidence-strength {
        display: inline-block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em;
        background: rgba(255,188,0,.1); color: #b58a00; padding: 2px 8px; border-radius: 30px; margin-bottom: 8px;
    }
    .evidence-assessment { font-size: 12.5px; font-style: italic; color: #6c757d; margin-bottom: 8px; }
    .evidence-text { font-size: 13px; color: #313a46; line-height: 1.6; margin-bottom: 10px; }
    .evidence-sources { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
    .evidence-sources a {
        font-size: 11.5px; font-weight: 600; color: #727cf5; background: #f1f3fa;
        padding: 4px 10px; border-radius: 30px; text-decoration: none;
    }
    .evidence-sources a:hover { background: rgba(114,124,245,.12); }
    .evidence-note { font-size: 12px; color: #98a6ad; margin: 0 0 10px; }

    .evidence-flag {
        font-size: 12px; font-weight: 600; padding: 8px 12px; border-radius: 6px; margin-bottom: 10px;
        background: #fff8e6; color: #96751f; border: 1px solid rgba(255,188,0,.25);
    }
    .evidence-flag strong { text-transform: uppercase; font-size: 10.5px; letter-spacing: .03em; display: block; margin-bottom: 2px; }

    .adverse-block { border: 1px solid #eef2f7; border-radius: 6px; padding: 10px 12px; margin-top: 6px; }
    .adverse-block-head { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
    .adverse-badge {
        display: inline-block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em;
        padding: 2px 9px; border-radius: 30px;
    }
    .adverse-badge.none { background: rgba(10,207,151,.1); color: #0acf97; }
    .adverse-badge.low, .adverse-badge.moderate { background: rgba(255,188,0,.1); color: #b58a00; }
    .adverse-badge.high, .adverse-badge.critical { background: rgba(250,71,71,.1); color: #fa4747; }
    .adverse-date { font-size: 11px; color: #98a6ad; }
    .adverse-summary { font-size: 12.5px; color: #313a46; line-height: 1.6; margin-bottom: 6px; }
    .adverse-treatment { font-size: 12px; color: #6c757d; line-height: 1.6; margin: 0; }
    .adverse-treatment strong { color: #313a46; }

    /* Criteria modal */
    .criteria-html-content h1,
    .criteria-html-content h2,
    .criteria-html-content h3 {
        color: #313a46;
        font-weight: 700;
        margin-top: 1.25rem;
        margin-bottom: 0.6rem;
    }
    .criteria-html-content ul,
    .criteria-html-content ol {
        padding-left: 1.4rem;
        margin-bottom: 1.2rem;
    }
    .criteria-html-content strong {
        color: #727cf5;
        font-weight: 700;
    }
    .rank-badge {
        display: inline-flex; align-items: center; justify-content: center;
        width: 26px; height: 26px; border-radius: 50%;
        background: #f1f3fa; color: #6c757d; font-weight: 700; font-size: 12px;
    }
    .rank-badge.top3 { background: rgba(114,124,245,.12); color: #727cf5; }
    .sector-heading {
        display: flex; align-items: center; gap: 10px;
        margin: 28px 0 14px;
    }
    .sector-heading:first-of-type { margin-top: 0; }
    .sector-heading h4 {
        margin: 0; font-size: 19px; font-weight: 800; color: #727cf5;
        text-transform: uppercase; letter-spacing: .03em;
    }
    .sector-heading .sector-count {
        background: #eef2f7; color: #6c757d; padding: 2px 10px;
        border-radius: 30px; font-size: 11px; font-weight: 700;
    }
    .sector-heading::after {
        content: ''; flex: 1; height: 1px; background: #eef2f7;
    }
    /* This page has no "action" column, so the last header shouldn't get
       the shared nominees-table treatment reserved for a voting-input column. */
    .nominees-table thead th:last-child {
        background: #f7f8fc !important;
        color: #98a6ad !important;
        text-align: left !important;
    }
    .you-voted-badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 4px 10px; border-radius: 30px; font-weight: 700; font-size: 12px;
    }
    .you-voted-badge.pending { background: #f1f3fa; color: #98a6ad; }
    .you-voted-badge.scored { background: rgba(10,207,151,.1); color: #0acf97; }
    .you-voted-badge.commented { background: rgba(255,188,0,.1); color: #b58a00; }
    .score-select { min-width: 90px; }
    .comment-btn { white-space: nowrap; }
    .comment-btn.has-comment {
        background: rgba(114,124,245,.1); color: #727cf5; border-color: rgba(114,124,245,.3);
    }
    .clear-btn {
        border: none; background: none; color: #98a6ad; font-size: 15px;
        line-height: 1; padding: 0 2px; flex-shrink: 0;
    }
    .clear-btn:hover { color: #fa3a58; }
    tr.row-incomplete { background: rgba(250,58,88,.06); }
    tr.row-voted { background: rgba(10,207,151,.04); }
    .vote-footer {
        padding: 16px 20px; border-top: 1px solid #eef2f7;
        display: flex; justify-content: flex-end; align-items: center;
    }
    .btn-submit-vote { border-radius: 30px; font-weight: 700; letter-spacing: .03em; }
    .btn-submit-vote:disabled { opacity: .75; }
    .nom-stat.is-complete .val { color: #0acf97; }
    .already-voted-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(10,207,151,.1); color: #0acf97; border: 1px solid rgba(10,207,151,.25);
        padding: 6px 14px; border-radius: 30px; font-weight: 700; font-size: 12.5px;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card nom-hero mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h2 class="nom-title">Top Nominees <span style="color:#c9cff6">by Category</span></h2>
                            <p class="nom-subtitle">Score the nominees in each award category</p>
                        </div>
                        <div class="col-lg-4">
                            <div class="d-flex justify-content-lg-end gap-2 flex-wrap">
                                <div class="nom-stat">
                                    <div class="val">{{ count($sectors) }}</div>
                                    <div class="lbl">Sectors</div>
                                </div>
                                <div class="nom-stat @if($votedPercentage == 100) is-complete @endif">
                                    <div class="val">{{ $votedPercentage }}%</div>
                                    <div class="lbl">Voted &middot; {{ $votedCategories }}/{{ $totalCategories }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($votedPercentage == 100 && !$feedbackSubmitted)
    <div class="row">
        <div class="col-12">
            <div class="alert d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:#f1f3fa; border:1px solid rgba(114,124,245,.25); border-radius:10px;">
                <div>
                    <strong style="color:#313a46;">You've voted in every category — thank you.</strong>
                    <span style="color:#6c757d;"> We'd appreciate 5–7 minutes of your feedback on the judging process.</span>
                </div>
                <a href="{{ route('admin.judge_feedback_survey', $award_program) }}" class="btn btn-sm btn-primary">Share Feedback</a>
            </div>
        </div>
    </div>
    @endif

    @forelse ($sectors as $sectorName => $categories)
    <div class="sector-heading">
        <h4>{{ $sectorName }}</h4>
        <span class="sector-count">{{ count($categories) }} {{ Str::plural('award', count($categories)) }}</span>
    </div>

    @foreach ($categories as $category)
    <div class="row">
        <div class="col-12">
            <div class="card cat-card">
                <div class="card-header">
                    <h5>{{ $category['award']->name ?? 'Untitled Award' }}</h5>
                    <button class="btn btn-sm btn-outline-secondary view-criteria-btn" data-name="{{ $category['award']->name }}" data-index="{{ $category['award']->id }}" onClick="openCriteriaModal(this)">
                        <i class="mdi mdi-information-outline me-1"></i> View Criteria
                    </button>
                    <template id="criteria-template-{{ $category['award']->id }}">{!! $category['award']->criteria !!}</template>
                </div>
                <form class="vote-form" method="POST" action="{{ route('admin.top_nominees.vote', $award_program) }}">
                    @csrf
                    <input type="hidden" name="award_id" value="{{ $category['award']->id }}">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="nominees-table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 6%">{{ $category['by_votes'] ? 'Rank' : 'No.' }}</th>
                                        <th>Nominee Name</th>
                                        @if($category['by_votes'])<th style="width: 12%">Public Votes</th>@endif
                                        <th style="width: 10%">You Voted</th>
                                        <th style="width: 12%">
                                            @if ($category['criteria']->isNotEmpty())
                                                Rubric Score
                                            @else
                                                Score (1-10)
                                            @endif
                                        </th>
                                        <th style="width: 15%">Comment</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $rank = 0; @endphp
                                    @foreach ($category['nominees'] as $nominee)
                                    @php $rank++; @endphp
                                    <tr class="nominee-row @if($category['already_voted']) row-voted @endif">
                                        <td>
                                            <span class="rank-badge @if($category['by_votes'] && $rank <= 3) top3 @endif">{{ $rank }}</span>
                                        </td>
                                        @php
                                            $nomineeEvidence = $category['evidence'][$nominee->nominee_id] ?? collect();
                                        @endphp
                                        <td class="nominee-name-cell">
                                            {{ $nominee->nominee?->name }}
                                            <div class="nominee-links">
                                                <button type="button" class="view-criteria-link" data-name="{{ $category['award']->name }}" data-index="{{ $category['award']->id }}" onClick="openCriteriaModal(this)">
                                                    <i class="mdi mdi-information-outline"></i> Criteria
                                                </button>
                                                <button type="button" class="view-criteria-link @if($nomineeEvidence->isNotEmpty()) has-evidence @endif" data-name="{{ $nominee->nominee?->name }}" data-index="{{ $category['award']->id }}-{{ $nominee->nominee_id }}" onClick="openEvidenceModal(this)">
                                                    <i class="mdi mdi-file-search-outline"></i> Evidence @if($nomineeEvidence->isNotEmpty())({{ $nomineeEvidence->count() }})@endif
                                                </button>
                                            </div>
                                            <template id="evidence-template-{{ $category['award']->id }}-{{ $nominee->nominee_id }}">
                                                @foreach ($nominee->submissions ?? [] as $submission)
                                                <div class="evidence-item">
                                                    <div class="evidence-item-head"><h5>Nomination</h5></div>
                                                    <p class="evidence-text" style="white-space:pre-line">{{ $submission->profile_text }}</p>
                                                    <p class="evidence-text" style="white-space:pre-line">{{ $submission->statement_text }}</p>
                                                    <ul>
                                                        @foreach ($submission->achievements as $achievement)
                                                        <li>{{ $achievement->description }}</li>
                                                        @endforeach
                                                    </ul>
                                                    @if($submission->conduct_disclosure)
                                                    <p class="evidence-note" style="white-space:pre-line"><strong>Disclosures:</strong> {{ $submission->conduct_disclosure }}</p>
                                                    @endif
                                                </div>
                                                @endforeach
                                                @forelse ($nomineeEvidence as $item)
                                                <div class="evidence-item">
                                                    <div class="evidence-item-head">
                                                        <h5>{{ $item->criterion }}</h5>
                                                        @if($item->weight)<span class="evidence-weight">{{ $item->weight }}%</span>@endif
                                                    </div>
                                                    @if($item->strength)
                                                    <span class="evidence-strength">{{ $item->strength }}</span>
                                                    @endif
                                                    @if($item->assessment)
                                                    <p class="evidence-assessment">{{ $item->assessment }}</p>
                                                    @endif
                                                    @if($item->evidence)
                                                    <p class="evidence-text">{{ $item->evidence }}</p>
                                                    @endif
                                                    @if($item->primary_url || $item->authority_url || $item->secondary_url)
                                                    <div class="evidence-sources">
                                                        @if($item->primary_url)<a href="{{ $item->primary_url }}" target="_blank" rel="noopener">{{ $item->primary_source ?: 'Primary Source' }}</a>@endif
                                                        @if($item->authority_url)<a href="{{ $item->authority_url }}" target="_blank" rel="noopener">{{ $item->authority_source ?: 'Authority Source' }}</a>@endif
                                                        @if($item->secondary_url)<a href="{{ $item->secondary_url }}" target="_blank" rel="noopener">{{ $item->secondary_source ?: 'Secondary Source' }}</a>@endif
                                                    </div>
                                                    @endif
                                                    @if($item->verification_note)
                                                    <p class="evidence-note"><strong>Judge should still verify:</strong> {{ $item->verification_note }}</p>
                                                    @endif
                                                    @if($item->competition_status && !str_contains(strtolower($item->competition_status), 'ready'))
                                                    <div class="evidence-flag"><strong>Status</strong>{{ $item->competition_status }}</div>
                                                    @endif
                                                    @if($item->eligibility_treatment && (str_contains(strtoupper($item->eligibility_treatment), 'EXCLUD') || str_contains(strtoupper($item->eligibility_treatment), 'HOLD')))
                                                    <div class="evidence-flag"><strong>Eligibility</strong>{{ $item->eligibility_treatment }}</div>
                                                    @endif
                                                    @if($item->adverse_materiality)
                                                    @php
                                                        $matLower = strtolower($item->adverse_materiality);
                                                        $matClass = (str_contains($matLower, 'critical') || str_contains($matLower, 'high'))
                                                            ? 'critical'
                                                            : ((str_contains($matLower, 'moderate') || str_contains($matLower, 'medium') || str_contains($matLower, 'low')) ? 'moderate' : 'none');
                                                    @endphp
                                                    <div class="adverse-block">
                                                        <div class="adverse-block-head">
                                                            <span class="adverse-badge {{ $matClass }}">Adverse media: {{ $item->adverse_materiality }}</span>
                                                            @if($item->adverse_event_date)<span class="adverse-date">{{ $item->adverse_event_date }}</span>@endif
                                                        </div>
                                                        @if($item->adverse_summary)<p class="adverse-summary">{{ $item->adverse_summary }}</p>@endif
                                                        @if($item->adverse_source_1 || $item->adverse_source_2)
                                                        <div class="evidence-sources">
                                                            @if($item->adverse_source_1)<a href="{{ $item->adverse_source_1 }}" target="_blank" rel="noopener">Adverse source 1</a>@endif
                                                            @if($item->adverse_source_2)<a href="{{ $item->adverse_source_2 }}" target="_blank" rel="noopener">Adverse source 2</a>@endif
                                                        </div>
                                                        @endif
                                                        @if($item->judge_materiality_treatment)<p class="adverse-treatment"><strong>Judge treatment:</strong> {{ $item->judge_materiality_treatment }}</p>@endif
                                                    </div>
                                                    @endif
                                                </div>
                                                @empty
                                                @if(count($nominee->submissions ?? []) === 0)
                                                <p class="text-muted mb-0">No evidence on file for this nominee yet.</p>
                                                @endif
                                                @endforelse
                                            </template>
                                        </td>
                                        @if($category['by_votes'])<td><span class="votes-badge">{{ $nominee->voteCount }}</span></td>@endif
                                        @php
                                            $oldScore = old('scores.'.$nominee->nominee_id);
                                            $oldComment = old('comments.'.$nominee->nominee_id);
                                            $myVote = $category['already_voted'] ? ($category['my_votes'][$nominee->nominee_id] ?? null) : null;
                                        @endphp
                                        <td>
                                            @if ($myVote && $myVote->votes !== null)
                                            <span class="you-voted-badge scored">{{ $myVote->votes }}</span>
                                            @elseif ($myVote && $myVote->comment)
                                            <span class="you-voted-badge commented"><i class="mdi mdi-comment-outline"></i> Comment</span>
                                            @else
                                            <span class="you-voted-badge pending">&mdash;</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($category['criteria']->isNotEmpty())
                                            @php
                                                $oldCriterionScores = old('criterion_scores.'.$nominee->nominee_id, []);
                                                $filledCount = collect($oldCriterionScores)->filter(fn ($s) => trim((string) $s) !== '')->count();
                                            @endphp
                                            <div class="d-flex align-items-center gap-1">
                                                @foreach ($category['criteria'] as $criterion)
                                                <input type="hidden"
                                                    name="criterion_scores[{{ $nominee->nominee_id }}][{{ $criterion->id }}]"
                                                    id="criterion-score-{{ $category['award']->id }}-{{ $nominee->nominee_id }}-{{ $criterion->id }}"
                                                    class="criterion-score-input"
                                                    value="{{ $oldCriterionScores[$criterion->id] ?? '' }}">
                                                @endforeach
                                                <button type="button" class="btn btn-sm btn-outline-secondary comment-btn rubric-score-btn {{ $filledCount === $category['criteria']->count() ? 'has-comment' : '' }}"
                                                    data-award-id="{{ $category['award']->id }}"
                                                    data-nominee-id="{{ $nominee->nominee_id }}"
                                                    data-nominee-name="{{ $nominee->nominee?->name }}"
                                                    data-criteria='{{ $category['criteria']->map(fn ($c) => ['id' => $c->id, 'label' => $c->label, 'weight_pct' => $c->weight_pct])->toJson() }}'
                                                    onClick="openRubricModal(this)"
                                                    @if($category['already_voted']) disabled @endif>
                                                    <i class="mdi mdi-{{ $filledCount === $category['criteria']->count() ? 'check-circle-outline' : 'star-outline' }} me-1"></i>
                                                    {{ $filledCount === $category['criteria']->count() ? 'Scored' : 'Score Nominee' }}
                                                </button>
                                                <button type="button" class="clear-btn" title="Clear score" onClick="clearRubricScore(this)" @if($category['already_voted']) disabled @endif>
                                                    <i class="mdi mdi-close-circle-outline"></i>
                                                </button>
                                            </div>
                                            @else
                                            <div class="d-flex align-items-center gap-1">
                                                <select name="scores[{{ $nominee->nominee_id }}]" id="score-{{ $category['award']->id }}-{{ $nominee->nominee_id }}" class="form-select form-select-sm score-select" @if($category['already_voted']) disabled @endif>
                                                    <option value="">Select</option>
                                                    @for ($i = 1; $i <= 10; $i++)
                                                    <option value="{{ $i }}" {{ (string) $oldScore === (string) $i ? 'selected' : '' }}>{{ $i }}</option>
                                                    @endfor
                                                </select>
                                                <button type="button" class="clear-btn" title="Clear score" onClick="clearScore(this)" @if($category['already_voted']) disabled @endif>
                                                    <i class="mdi mdi-close-circle-outline"></i>
                                                </button>
                                            </div>
                                            @endif
                                        </td>
                                        <td>
                                            <input type="hidden" name="comments[{{ $nominee->nominee_id }}]" id="comment-input-{{ $category['award']->id }}-{{ $nominee->nominee_id }}" class="comment-input" value="{{ $oldComment }}">
                                            <div class="d-flex align-items-center gap-1">
                                                <button type="button" class="btn btn-sm btn-outline-secondary comment-btn {{ $oldComment ? 'has-comment' : '' }}" id="comment-btn-{{ $category['award']->id }}-{{ $nominee->nominee_id }}"
                                                    data-award-id="{{ $category['award']->id }}"
                                                    data-nominee-id="{{ $nominee->nominee_id }}"
                                                    data-nominee-name="{{ $nominee->nominee?->name }}"
                                                    onClick="openCommentModal(this)"
                                                    @if($category['already_voted']) disabled @endif>
                                                    <i class="mdi mdi-comment-{{ $oldComment ? 'check-outline' : 'outline' }} me-1"></i> {{ $oldComment ? 'Comment Added' : 'Add Comment' }}
                                                </button>
                                                <button type="button" class="clear-btn" title="Clear comment" onClick="clearComment(this)" @if($category['already_voted']) disabled @endif>
                                                    <i class="mdi mdi-close-circle-outline"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="vote-footer">
                        @if ($category['already_voted'])
                        <span class="already-voted-badge"><i class="mdi mdi-check-circle"></i> You already voted for this award</span>
                        @else
                        <button type="submit" class="btn btn-primary btn-submit-vote">
                            <i class="mdi mdi-check-circle-outline me-1"></i> <span class="btn-label">SUBMIT VOTE</span>
                        </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
    @empty
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">
                    There are no nominees to score yet.
                </div>
            </div>
        </div>
    </div>
    @endforelse
</div>

<!-- Criteria Modal -->
<div class="modal fade" id="criteriaModal" tabindex="-1" aria-labelledby="criteriaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="criteriaModalLabel">Award Criteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 id="modalAwardName" class="mb-4 fw-bold text-primary"></h4>
                <div id="modalCriteriaBody" class="criteria-html-content">
                    <!-- Content injected via JS -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Evidence Modal -->
<div class="modal fade" id="evidenceModal" tabindex="-1" aria-labelledby="evidenceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="evidenceModalLabel">Evidence &amp; Sources</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 id="modalEvidenceNomineeName" class="mb-4 fw-bold text-primary"></h4>
                <div id="modalEvidenceBody">
                    <!-- Content injected via JS -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Comment Modal -->
<div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="commentModalLabel">Comment on Nominee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 id="commentModalNomineeName" class="mb-3 fw-bold"></h6>
                <label for="commentTextarea" class="form-label text-muted small">Reason for not scoring this nominee (or any other note):</label>
                <textarea id="commentTextarea" class="form-control" rows="4" placeholder="e.g. Insufficient information provided for evaluation"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onClick="saveComment()">Save Comment</button>
            </div>
        </div>
    </div>
</div>

<!-- Rubric Score Modal -->
<div class="modal fade" id="rubricModal" tabindex="-1" aria-labelledby="rubricModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rubricModalLabel">Score Nominee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 id="rubricModalNomineeName" class="mb-3 fw-bold"></h6>
                <div id="rubricCriteriaRows"></div>
                <div class="d-flex justify-content-between align-items-center mt-3 pt-2" style="border-top: 1px solid #eef2f7;">
                    <span class="text-muted small">Weighted overall</span>
                    <strong id="rubricOverallPreview">&mdash;</strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onClick="saveRubricScore()">Save Scores</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function openCriteriaModal(element) {
    const awardName = element.getAttribute('data-name');
    const index = element.getAttribute('data-index');

    const template = document.getElementById(`criteria-template-${index}`);
    const modalBody = document.getElementById('modalCriteriaBody');
    const modalTitle = document.getElementById('modalAwardName');

    modalTitle.innerText = awardName;
    modalBody.innerHTML = template.innerHTML;

    const myModal = new bootstrap.Modal(document.getElementById('criteriaModal'));
    myModal.show();
}

function openEvidenceModal(element) {
    const nomineeName = element.getAttribute('data-name');
    const index = element.getAttribute('data-index');

    const template = document.getElementById(`evidence-template-${index}`);
    const modalBody = document.getElementById('modalEvidenceBody');
    const modalTitle = document.getElementById('modalEvidenceNomineeName');

    modalTitle.innerText = nomineeName;
    modalBody.innerHTML = template.innerHTML;

    const myModal = new bootstrap.Modal(document.getElementById('evidenceModal'));
    myModal.show();
}

let currentCommentTarget = null;

function openCommentModal(element) {
    const awardId = element.getAttribute('data-award-id');
    const nomineeId = element.getAttribute('data-nominee-id');
    const nomineeName = element.getAttribute('data-nominee-name');
    currentCommentTarget = { awardId, nomineeId };

    const input = document.getElementById(`comment-input-${awardId}-${nomineeId}`);
    document.getElementById('commentModalNomineeName').innerText = nomineeName;
    document.getElementById('commentTextarea').value = input.value;

    const myModal = new bootstrap.Modal(document.getElementById('commentModal'));
    myModal.show();
}

function saveComment() {
    if (!currentCommentTarget) return;

    const { awardId, nomineeId } = currentCommentTarget;
    const text = document.getElementById('commentTextarea').value.trim();

    document.getElementById(`comment-input-${awardId}-${nomineeId}`).value = text;

    const btn = document.getElementById(`comment-btn-${awardId}-${nomineeId}`);
    if (text !== '') {
        btn.classList.add('has-comment');
        btn.innerHTML = '<i class="mdi mdi-comment-check-outline me-1"></i> Comment Added';
    } else {
        btn.classList.remove('has-comment');
        btn.innerHTML = '<i class="mdi mdi-comment-outline me-1"></i> Add Comment';
    }

    bootstrap.Modal.getInstance(document.getElementById('commentModal')).hide();
    updateRowState(btn.closest('tr.nominee-row'));
}

function clearScore(button) {
    const row = button.closest('tr.nominee-row');
    const select = row.querySelector('select.score-select');
    select.value = '';
    updateRowState(row);
}

let currentRubricTarget = null;

function rubricOverallPct(criteria, scores) {
    let total = 0;
    criteria.forEach(function (c) {
        const s = scores[c.id];
        if (s !== '' && s !== undefined) total += (Number(s) / 5) * c.weight_pct;
    });
    return Math.round(total * 100) / 100;
}

function openRubricModal(element) {
    const awardId = element.getAttribute('data-award-id');
    const nomineeId = element.getAttribute('data-nominee-id');
    const nomineeName = element.getAttribute('data-nominee-name');
    const criteria = JSON.parse(element.getAttribute('data-criteria'));
    currentRubricTarget = { awardId, nomineeId, criteria };

    document.getElementById('rubricModalNomineeName').innerText = nomineeName;

    const rows = document.getElementById('rubricCriteriaRows');
    rows.innerHTML = '';

    criteria.forEach(function (c) {
        const hidden = document.getElementById(`criterion-score-${awardId}-${nomineeId}-${c.id}`);
        const current = hidden ? hidden.value : '';

        const row = document.createElement('div');
        row.className = 'mb-2';
        row.innerHTML = `
            <label class="form-label small mb-1">${c.label} <span class="text-muted">(${c.weight_pct}%)</span></label>
            <select class="form-select form-select-sm rubric-criterion-select" data-criterion-id="${c.id}">
                <option value="">Select (0-5)</option>
                ${[0, 1, 2, 3, 4, 5].map(function (i) {
                    return `<option value="${i}" ${String(current) === String(i) ? 'selected' : ''}>${i}</option>`;
                }).join('')}
            </select>`;
        rows.appendChild(row);
    });

    updateRubricPreview();
    rows.querySelectorAll('.rubric-criterion-select').forEach(function (select) {
        select.addEventListener('change', updateRubricPreview);
    });

    const myModal = new bootstrap.Modal(document.getElementById('rubricModal'));
    myModal.show();
}

function updateRubricPreview() {
    if (!currentRubricTarget) return;
    const scores = {};
    document.querySelectorAll('#rubricCriteriaRows .rubric-criterion-select').forEach(function (select) {
        scores[select.getAttribute('data-criterion-id')] = select.value;
    });
    const allFilled = currentRubricTarget.criteria.every(function (c) { return scores[c.id] !== ''; });
    document.getElementById('rubricOverallPreview').innerText = allFilled
        ? rubricOverallPct(currentRubricTarget.criteria, scores) + '%'
        : '—';
}

function saveRubricScore() {
    if (!currentRubricTarget) return;
    const { awardId, nomineeId, criteria } = currentRubricTarget;

    const scores = {};
    document.querySelectorAll('#rubricCriteriaRows .rubric-criterion-select').forEach(function (select) {
        scores[select.getAttribute('data-criterion-id')] = select.value;
    });

    const filledCount = criteria.filter(function (c) { return scores[c.id] !== ''; }).length;
    if (filledCount !== 0 && filledCount !== criteria.length) {
        toastr.options = { "closeButton": true, "progressBar": true, "preventDuplicates": true };
        toastr.error('Please score every criterion, or leave all of them blank and add a comment instead.');
        return;
    }

    criteria.forEach(function (c) {
        const hidden = document.getElementById(`criterion-score-${awardId}-${nomineeId}-${c.id}`);
        if (hidden) hidden.value = scores[c.id];
    });

    const btn = document.querySelector(`.rubric-score-btn[data-award-id="${awardId}"][data-nominee-id="${nomineeId}"]`);
    if (btn) {
        if (filledCount === criteria.length) {
            btn.classList.add('has-comment');
            btn.innerHTML = '<i class="mdi mdi-check-circle-outline me-1"></i> Scored';
        } else {
            btn.classList.remove('has-comment');
            btn.innerHTML = '<i class="mdi mdi-star-outline me-1"></i> Score Nominee';
        }
    }

    bootstrap.Modal.getInstance(document.getElementById('rubricModal')).hide();
    if (btn) updateRowState(btn.closest('tr.nominee-row'));
}

function clearRubricScore(button) {
    const row = button.closest('tr.nominee-row');
    row.querySelectorAll('input.criterion-score-input').forEach(function (input) {
        input.value = '';
    });
    const btn = row.querySelector('.rubric-score-btn');
    if (btn) {
        btn.classList.remove('has-comment');
        btn.innerHTML = '<i class="mdi mdi-star-outline me-1"></i> Score Nominee';
    }
    updateRowState(row);
}

function clearComment(button) {
    const row = button.closest('tr.nominee-row');
    const commentInput = row.querySelector('input.comment-input');
    const commentBtn = row.querySelector('.comment-btn');

    commentInput.value = '';
    commentBtn.classList.remove('has-comment');
    commentBtn.innerHTML = '<i class="mdi mdi-comment-outline me-1"></i> Add Comment';

    updateRowState(row);
}

// A nominee only needs ONE of {score, comment} — a comment is treated as a
// judge's reason for deliberately not scoring that nominee, not an addition
// to a score. Re-run after every score/comment change so the incomplete
// highlight (and the submit-time check) always reflect the current state.
// Rows in an already-voted award are disabled and always blank here (their
// real submitted values live in the "You Voted" column) — never flag those
// as incomplete, that highlight is only for votes still pending action.
function updateRowState(row) {
    if (!row) return;
    const select = row.querySelector('select.score-select');
    const rubricInputs = row.querySelectorAll('input.criterion-score-input');

    if (rubricInputs.length) {
        const rubricBtn = row.querySelector('.rubric-score-btn');
        if (rubricBtn && rubricBtn.disabled) {
            row.classList.remove('row-incomplete');
            return;
        }
        const filledCount = Array.from(rubricInputs).filter(function (i) { return i.value !== ''; }).length;
        const hasScore = filledCount === rubricInputs.length;
        const hasComment = row.querySelector('input.comment-input').value.trim() !== '';
        row.classList.toggle('row-incomplete', !hasScore && !hasComment);
        return;
    }

    if (select.disabled) {
        row.classList.remove('row-incomplete');
        return;
    }
    const hasScore = select.value !== '';
    const hasComment = row.querySelector('input.comment-input').value.trim() !== '';
    row.classList.toggle('row-incomplete', !hasScore && !hasComment);
}

document.querySelectorAll('select.score-select').forEach(function (select) {
    select.addEventListener('change', function () {
        updateRowState(select.closest('tr.nominee-row'));
    });
});

// Highlight any row still incomplete after a failed submit brought the judge
// back here with previously entered scores/comments restored.
document.querySelectorAll('tr.nominee-row').forEach(updateRowState);

document.querySelectorAll('.vote-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        const rows = form.querySelectorAll('.nominee-row');
        let missing = 0;

        rows.forEach(function (row) {
            updateRowState(row);
            if (row.classList.contains('row-incomplete')) missing++;
        });

        if (missing > 0) {
            e.preventDefault();
            toastr.options = { "closeButton": true, "progressBar": true, "preventDuplicates": true };
            toastr.error('Please select a score or add a comment for every nominee before submitting.');
            return;
        }

        const submitBtn = form.querySelector('.btn-submit-vote');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.querySelector('.btn-label').innerText = 'Submitting...';
            submitBtn.querySelector('i').className = 'spinner-border spinner-border-sm me-1';
        }
    });
});
</script>

@if (Session::has('success'))
<script>
    toastr.options = { "closeButton": true, "progressBar": true, "preventDuplicates": true };
    toastr.success("{{ session('success') }}");
</script>
@endif

@if (Session::has('danger'))
<script>
    toastr.options = { "closeButton": true, "progressBar": true, "preventDuplicates": true };
    toastr.error("{{ session('danger') }}");
</script>
@endif
@endsection
