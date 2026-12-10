@extends('layouts.admin.master')

@section('title', 'Award Results')

@section('style')
<link href="{{asset('assets/css/judges_redesign.css')}}" rel="stylesheet" type="text/css" />
<style>
    .results-table td { font-size: 0.85rem; padding: 1.25rem 1rem; }
    .results-table th { white-space: nowrap; background: #faf7f0 !important; }
    .winner-badge {
        background: #e9f3ed;
        color: #1f7a4d;
        padding: 0.4rem 1rem;
        border-radius: 0;
        font-weight: 700;
        font-size: 0.75rem;
        
        border: 1px solid #10b98133;
    }
    .overall-score { font-weight: 800; color: #b3261e; font-size: 1.1rem; }
    .score-cell { font-weight: 600; color: #5c5443; }
</style>
@endsection

@section('content')
<div class="judges-container">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between p-4 bg-white">
                <div class="d-flex align-items-center">
                    <div class="avatar-md bg-soft-primary d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: #faf7f0;">
                        <i class="mdi mdi-chart-box-outline text-primary fs-3"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">Calculated Results</h4>
                        <p class="text-muted mb-0">Award: <span class="fw-bold text-dark">{{ $awards[0]->awards->name }}</span></p>
                    </div>
                </div>
                <div>
                    <a href="{{ url()->previous() }}" class="btn btn-light px-4 fw-bold text-muted border">
                        <i class="mdi mdi-arrow-left me-1"></i> Back to Overview
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="category-card border-0">
        <div class="category-header py-3 px-4" style="background: var(--sector-gradient);">
            <h3 class="category-title fs-4">Nominee Rankings</h3>
        </div>
        <div class="category-body p-0">
            <div class="table-responsive">
                <table class="awards-table results-table mb-0">
                    <thead>
                        <tr>
                            <th>Nominee Name</th>
                            <th>Votes Cast</th>
                            <th>Votes %</th>
                            <th>Name</th>
                            <th>Title</th>
                            <th>LinkedIn</th>
                            <th>Membership</th>
                            <th>Board Committee</th>
                            <th>Policy (Fin Crime)</th>
                            <th>AML Policy</th>
                            <th>Documentation</th>
                            <th>Judges Total</th>
                            <th>Judges %</th>
                            <th>80% Weight</th>
                            <th>20% Weight</th>
                            <th class="text-center" style="background: #fbeceb !important; color: #b3261e;">Overall Score</th>
                            <th class="text-end">Final Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($awards as $awp)
                        <tr class="{{ $awp->status == 'WINNER' ? 'bg-soft-success' : '' }}">
                            <td class="fw-bold text-dark">{{ $awp->nominee?->name }}</td>
                            <td class="score-cell">{{ $awp->number_of_votes }}</td>
                            <td class="score-cell">{{ number_format($awp->percentage_votes, 2) }}%</td>
                            <td class="score-cell">{{ $awp->names }}</td>
                            <td class="score-cell">{{ $awp->title }}</td>
                            <td style="min-width: 200px;" class="text-muted small">{{ $awp->profile_on_linkedIn }}</td>
                            <td style="min-width: 250px;" class="text-muted small">{{ $awp->recognised_professional_association_membership }}</td>
                            <td style="min-width: 250px;" class="text-muted small">{{ $awp->board_committee_in_place_covering_risk_management }}</td>
                            <td style="min-width: 250px;" class="text-muted small">{{ $awp->evidence_of_policy_on_fin_crime_prevention }}</td>
                            <td style="min-width: 250px;" class="text-muted small">{{ $awp->aml_policy }}</td>
                            <td style="min-width: 250px;" class="text-muted small">{{ $awp->documentation }}</td>
                            <td class="score-cell">{{ array_sum(json_decode($awp->judges_votes)) }}</td>
                            <td class="score-cell">{{ number_format($awp->total_of_judges_score_converted_to_percentage, 2) }}%</td>
                            <td class="score-cell">{{ number_format($awp->eighty_percent_of_judges_score, 2) }}%</td>
                            <td class="score-cell">{{ number_format($awp->twenty_percent_votes, 2) }}%</td>
                            <td class="text-center">
                                <span class="overall-score">{{ number_format($awp->overall_score, 2) }}%</span>
                            </td>
                            <td class="text-end">
                                @if ($awp->status == 'WINNER')
                                    <span class="winner-badge">
                                        <i class="mdi mdi-trophy-outline me-1"></i> WINNER
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted border fw-normal">{{ $awp->status }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>




@endsection
