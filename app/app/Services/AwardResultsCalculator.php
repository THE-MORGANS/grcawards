<?php

namespace App\Services;

use App\Models\Award;
use App\Models\AwardDemotion;
use App\Models\JudgesVotes;
use App\Models\Nominee;
use App\Models\Vote;
use Illuminate\Support\Facades\DB;

class AwardResultsCalculator
{
    /**
     * Overall Score = (Judges' Avg / 10 x 75%) + (Public Vote Share x 25%),
     * computed per nominee within a single award — except `is_judges_only`
     * awards (Phase 3, e.g. PS02/PS03/IN03), which score 100% on judges and
     * ignore public votes entirely, even if some happen to exist. Nominees
     * with no judge score and/or no public votes simply score 0% on that
     * side rather than being excluded.
     *
     * `judges_avg` is always read as a 0-10 scale here, regardless of
     * whether it came from legacy single-score judges_votes rows or from
     * Phase 3's 5-criterion rubric. The rubric's natural output is a 0-100
     * weighted percentage (score/5 x weight, summed); TopNomineesController
     * deliberately rescales that back down (/10) before caching it onto
     * judges_votes.votes, specifically so this formula never has to know
     * which scoring path produced the number. If that caching convention
     * ever changes, this /10 must change with it — this line decides every
     * ranking and podium on the site.
     *
     * Shared by the admin Award Winners pages (AwardWinnerController) and the
     * public Top 3 Finalists page (LandingPageController) so both always show
     * the exact same ranking, computed once, one way.
     *
     * Region-aware: whatever connection $award was fetched on (e.g. Award::on
     * ('grcawards_uk')->find(...)) is the connection every related query below
     * runs on too, so an Award from the UK/Europe database is scored entirely
     * against that database's own nominees/votes/judges_votes, never mixed
     * with the main one. $award->getConnectionName() is null for the default
     * connection, which Nominee::on(null) etc. treat as "use the default" —
     * so this is a no-op change for existing (single-database) callers.
     */
    public static function computeAwardResults(Award $award)
    {
        $connection = $award->getConnectionName();

        $nominees = Nominee::on($connection)->where('award_program_id', $award->award_program_id)
            ->get()
            ->filter(function ($nominee) use ($award) {
                $awardIds = json_decode($nominee->award_ids) ?? [];
                return in_array($award->id, $awardIds) && $award->sector_id == $nominee->sector_id;
            })
            ->values();

        $judgesVotes = JudgesVotes::on($connection)->where('award_id', $award->id)->get()->groupBy('nominee_id');

        $publicCounts = Vote::on($connection)->where('award_id', $award->id)
            ->select('nominee_id', DB::raw('count(*) as total'))
            ->groupBy('nominee_id')
            ->pluck('total', 'nominee_id');

        $totalPublicVotes = (int) $publicCounts->sum();

        $judgesOnly = (bool) $award->is_judges_only;

        $results = $nominees->map(function ($nominee) use ($judgesVotes, $publicCounts, $totalPublicVotes, $judgesOnly) {
            $rows = $judgesVotes->get($nominee->id, collect());
            $numeric = $rows->filter(fn ($v) => is_numeric($v->votes));
            $judgesAvg = $numeric->count() ? round($numeric->avg(fn ($v) => (float) $v->votes), 2) : null;
            $judgesPct = $judgesAvg !== null ? round(($judgesAvg / 10) * 100, 2) : 0;

            $publicCount = (int) ($publicCounts[$nominee->id] ?? 0);
            $publicPct = $totalPublicVotes > 0 ? round(($publicCount / $totalPublicVotes) * 100, 2) : 0;

            // Judges-only awards (Phase 2's is_judges_only flag, e.g. PS02/PS03/
            // IN03) are 100% judges by design, not just "0% public because no
            // public votes happened to be cast" — so public votes, even if some
            // exist (e.g. a stale UI path), are never weighted in here.
            $overall = $judgesOnly
                ? $judgesPct
                : round(($judgesPct * 0.75) + ($publicPct * 0.25), 2);

            return [
                'nominee_id' => $nominee->id,
                'nominee_name' => $nominee->name,
                'judges_avg' => $judgesAvg,
                'judges_scored_count' => $numeric->count(),
                'judges_pct' => $judgesPct,
                'public_votes' => $publicCount,
                'public_pct' => $publicPct,
                'judges_only' => $judgesOnly,
                'overall' => $overall,
            ];
        })
            // Phase 4 tie-break: "equal final scores are resolved by higher
            // independent judging score, then documented independent
            // moderation" — overall desc, then judges_pct desc as the
            // secondary key. A plain sortByDesc('overall') would leave ties
            // in arbitrary (insertion) order instead.
            ->sort(fn ($a, $b) => [$b['overall'], $b['judges_pct']] <=> [$a['overall'], $a['judges_pct']])
            ->values();

        $results = static::flagUnresolvedTies($results);

        [$results, $demotions] = static::applyDemotions($results, $award, $connection);

        return [
            'results' => $results,
            'total_public_votes' => $totalPublicVotes,
            'total_judges' => $judgesVotes->flatten()->pluck('judge_id')->unique()->count(),
            'demotions' => $demotions,
        ];
    }

    /**
     * A tie that survives the secondary (judges_pct) sort key is, per the
     * source doc, resolved by "documented independent moderation" — i.e.
     * manually, by an admin. This can't be auto-resolved, so it's just
     * flagged on every member of the tied cluster for admin attention
     * (surfaced in the podium UI) rather than silently picking one.
     */
    private static function flagUnresolvedTies($results)
    {
        $rows = $results->values()->all();

        for ($i = 0; $i < count($rows) - 1; $i++) {
            $rows[$i]['flagged_for_moderation'] = $rows[$i]['flagged_for_moderation'] ?? false;
            $rows[$i + 1]['flagged_for_moderation'] = $rows[$i + 1]['flagged_for_moderation'] ?? false;

            if ($rows[$i]['overall'] === $rows[$i + 1]['overall'] && $rows[$i]['judges_pct'] === $rows[$i + 1]['judges_pct']) {
                $rows[$i]['flagged_for_moderation'] = true;
                $rows[$i + 1]['flagged_for_moderation'] = true;
            }
        }

        if (count($rows) === 1) {
            $rows[0]['flagged_for_moderation'] = false;
        }

        return collect($rows);
    }

    /**
     * Admin demotions are an append-only log, not a stored position — every
     * demotion just swaps a nominee with whoever is directly below them at
     * that moment, in the order the demotions were recorded. Replaying them
     * on top of the natural (score) ranking on every computation is what
     * makes "demote 1st" cascade correctly (2nd becomes 1st) and keeps
     * everything self-consistent even as scores keep changing.
     */
    private static function applyDemotions($results, Award $award, $connection)
    {
        $demotions = AwardDemotion::on($connection)
            ->where('award_id', $award->id)
            ->with(['admin', 'nominee'])
            ->orderBy('id')
            ->get();

        $ranked = $results->values()->map(function ($row, $i) {
            $row['natural_rank'] = $i + 1;
            return $row;
        })->all();

        foreach ($demotions as $demotion) {
            $index = null;
            foreach ($ranked as $i => $row) {
                if ($row['nominee_id'] == $demotion->nominee_id) {
                    $index = $i;
                    break;
                }
            }

            if ($index !== null && isset($ranked[$index + 1])) {
                [$ranked[$index], $ranked[$index + 1]] = [$ranked[$index + 1], $ranked[$index]];
            }
        }

        $latestDemotionByNominee = $demotions->groupBy('nominee_id')->map->last();

        foreach ($ranked as $i => &$row) {
            $row['final_rank'] = $i + 1;
            $row['demoted'] = false;

            $latest = $latestDemotionByNominee->get($row['nominee_id']);
            if ($latest && $row['final_rank'] > $row['natural_rank']) {
                $row['demoted'] = true;
                $row['demotion'] = [
                    'id' => $latest->id,
                    'reason' => $latest->reason,
                    'admin_name' => optional($latest->admin)->fullname,
                    'created_at' => $latest->created_at,
                ];
            }
        }
        unset($row);

        return [collect($ranked), $demotions];
    }
}
