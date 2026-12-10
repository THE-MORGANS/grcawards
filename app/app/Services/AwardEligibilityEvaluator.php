<?php

namespace App\Services;

use App\Models\Award;

class AwardEligibilityEvaluator
{
    /**
     * "Proposed minimum independent judging score: 70%." — source doc.
     */
    public const MIN_JUDGING_THRESHOLD_PCT = 70;

    /**
     * "Competitive awards should have at least three qualified nominees."
     */
    public const MIN_QUALIFIED_NOMINEES = 3;

    // The 2026 edition was run and published under the old rules.
    public const RULES_FROM_YEAR = 2027;

    /**
     * Thin wrapper around AwardResultsCalculator::computeAwardResults() that
     * adds the business rules nothing checked before Phase 4: a nominee only
     * `meets_threshold` at >= 70% judging score, and the award itself is
     * `withheld` when there aren't enough nominees or nobody clears that
     * bar — "meeting the threshold does not guarantee recognition. An
     * award may be withheld."
     *
     * "Qualified nominees" here means every nominee this award has, since
     * there's no eligibility-screening/moderation flag on a nominee yet
     * (that's Phase 5's nomination moderation queue) — once that exists,
     * $qualifiedNomineesCount should only count nominees that passed
     * screening, not every submission.
     *
     * Ranking itself (including the tie-break and flagged_for_moderation)
     * is entirely AwardResultsCalculator's concern and is untouched here —
     * this only decides whether that ranking should produce a winner.
     */
    public static function evaluate(Award $award): array
    {
        $computed = AwardResultsCalculator::computeAwardResults($award);

        $results = $computed['results']->map(function ($row) {
            $row['meets_threshold'] = $row['judges_pct'] >= self::MIN_JUDGING_THRESHOLD_PCT;
            return $row;
        });

        $qualifiedNomineesCount = $results->count();
        $anyMeetsThreshold = $results->contains(fn ($row) => $row['meets_threshold']);

        $rulesApply = optional($award->awardProgram)->year >= self::RULES_FROM_YEAR;

        $withheldReason = null;
        if (!$rulesApply) {
            $withheldReason = null;
        } elseif ($qualifiedNomineesCount < self::MIN_QUALIFIED_NOMINEES) {
            $withheldReason = 'insufficient_nominees';
        } elseif (!$anyMeetsThreshold) {
            $withheldReason = 'below_judging_threshold';
        }

        return [
            'results' => $results,
            'total_public_votes' => $computed['total_public_votes'],
            'total_judges' => $computed['total_judges'],
            'demotions' => $computed['demotions'],
            'qualified_nominees_count' => $qualifiedNomineesCount,
            'withheld' => $withheldReason !== null,
            'withheld_reason' => $withheldReason,
        ];
    }

    public static function withheldReasonLabel(?string $reason): ?string
    {
        return match ($reason) {
            'insufficient_nominees' => 'Fewer than ' . self::MIN_QUALIFIED_NOMINEES . ' qualified nominees',
            'below_judging_threshold' => 'No nominee reached the ' . self::MIN_JUDGING_THRESHOLD_PCT . '% minimum judging score',
            default => null,
        };
    }
}
