<?php

namespace App\Http\Controllers\Judges;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\AwardRubricCriterion;
use App\Models\JudgeAuditLog;
use App\Models\JudgeCriterionScore;
use App\Models\JudgeFeedbackSurvey;
use App\Models\JudgesVotes;
use App\Models\NominationSubmission;
use App\Models\Nominee;
use App\Models\NomineeEvidence;
use App\Models\VoteCount;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;

class TopNomineesController extends Controller
{
    public function ViewTopNominees(Request $request, $award_program_id)
    {
        $award_program = Hashids::connection('awardProgram')->decode($award_program_id)[0] ?? null;
        $judgeId = auth('admin')->id();

        $awards = Award::with(['sector', 'awardProgram'])
            ->when($award_program, fn ($query) => $query->where('award_program_id', $award_program))
            ->get();

        $categories = [];

        foreach ($awards as $award) {
            $votes = VoteCount::with('nominee')
                ->where('award_id', $award->id)
                ->orderByDesc('voteCount')
                ->get()
                ->filter(fn ($vote) => $vote->nominee)
                ->values();

            // From 2027 judging comes before public voting, so there are no votes
            // to shortlist from: judges score every approved nominee.
            $byVotes = !$award->awardProgram->hasCycle();
            if (!$byVotes) {
                $votes = Nominee::forAward($award)->map(fn ($nominee) => (object) [
                    'nominee_id' => $nominee->id,
                    'nominee' => $nominee,
                    'submissions' => NominationSubmission::with('achievements')
                        ->where(['award_id' => $award->id, 'nominee_id' => $nominee->id, 'status' => 'approved'])
                        ->get(),
                ]);
            }

            if ($votes->isEmpty()) {
                continue;
            }

            $myVotes = JudgesVotes::where(['award_id' => $award->id, 'judge_id' => $judgeId])
                ->get()
                ->keyBy('nominee_id');

            $evidence = NomineeEvidence::where('award_id', $award->id)
                ->orderBy('weight', 'desc')
                ->get()
                ->groupBy('nominee_id');

            // Phase 3: awards seeded from the 2027 catalogue carry a 5-criterion
            // rubric; awards left over from before (the live 2026 edition) don't,
            // and keep scoring via the original single 1-10 field below.
            $criteria = AwardRubricCriterion::where('award_id', $award->id)
                ->orderBy('sort_order')
                ->get();

            $categories[] = [
                'award' => $award,
                'sector' => $award->sector?->name ?? 'Uncategorised',
                'nominees' => $byVotes ? $this->topFiveWithTies($votes) : $votes,
                'by_votes' => $byVotes,
                'already_voted' => $myVotes->isNotEmpty(),
                'my_votes' => $myVotes,
                'evidence' => $evidence,
                'criteria' => $criteria,
            ];
        }

        $sectors = collect($categories)
            ->groupBy('sector')
            ->sortKeys();

        $totalCategories = count($categories);
        $votedCategories = collect($categories)->where('already_voted', true)->count();
        $votedPercentage = $totalCategories > 0 ? round(($votedCategories / $totalCategories) * 100) : 0;

        $feedbackSubmitted = JudgeFeedbackSurvey::where(['admin_id' => $judgeId, 'award_program_id' => $award_program])->exists();

        return view('contents.admin.judge.top_nominees', compact('sectors', 'totalCategories', 'votedCategories', 'votedPercentage', 'feedbackSubmitted'))
            ->with(['award_program' => $award_program_id]);
    }

    public function SubmitVote(Request $request, $award_program_id)
    {
        $award_id = (int) $request->award_id;
        $comments = (array) $request->input('comments', []);
        $judgeId = auth('admin')->id();

        // The open dates only cover this program's awards, so refuse any other.
        $award = Award::where('award_program_id', Hashids::connection('awardProgram')->decode($award_program_id)[0] ?? null)->findOrFail($award_id);
        $nomineeIds = array_keys((array) $request->input('scores', []) + (array) $request->input('criterion_scores', []) + $comments);
        abort_if(array_diff($nomineeIds, Nominee::forAward($award)->pluck('id')->all()), 422);

        if (JudgesVotes::where(['award_id' => $award_id, 'judge_id' => $judgeId])->exists()) {
            $request->session()->flash('danger', 'You have already voted for this award.');
            return redirect()->back();
        }

        $criteria = AwardRubricCriterion::where('award_id', $award_id)->orderBy('sort_order')->get();

        if ($criteria->isNotEmpty()) {
            return $this->submitRubricVote($request, $award_id, $award_program_id, $judgeId, $criteria, $comments);
        }

        $scores = (array) $request->input('scores', []);

        foreach ($scores as $nomineeId => $score) {
            $score = trim((string) $score);
            $comment = trim((string) ($comments[$nomineeId] ?? ''));

            if ($score === '' && $comment === '') {
                $nomineeName = Nominee::find($nomineeId)?->name ?? "nominee #$nomineeId";
                $request->session()->flash('danger', "Please select a score or add a comment for $nomineeName before submitting.");
                return redirect()->back()->withInput();
            }

            // A comment on its own (no score) is a valid, deliberate "skip with reason" —
            // only enforce the 1-10 range when a score was actually given.
            if ($score !== '' && (!ctype_digit($score) || (int) $score < 1 || (int) $score > 10)) {
                $nomineeName = Nominee::find($nomineeId)?->name ?? "nominee #$nomineeId";
                $request->session()->flash('danger', "Score for $nomineeName must be between 1 and 10 (got \"$score\").");
                return redirect()->back()->withInput();
            }
        }

        foreach ($scores as $nomineeId => $score) {
            $score = trim((string) $score);
            $comment = trim((string) ($comments[$nomineeId] ?? ''));

            JudgesVotes::create([
                'judge_id' => $judgeId,
                'award_id' => $award_id,
                'nominee_id' => $nomineeId,
                'nominee_name' => Nominee::find($nomineeId)?->name,
                'votes' => $score !== '' ? $score : null,
                'comment' => $comment !== '' ? $comment : null,
            ]);
        }

        $awardProgramId = Hashids::connection('awardProgram')->decode($award_program_id)[0] ?? null;
        JudgeAuditLog::record(auth('admin')->user(), 'vote', $award_id, $awardProgramId);

        $request->session()->flash('success', 'Your vote has been submitted successfully.');
        return redirect()->back();
    }

    /**
     * Phase 3's 5-criterion rubric path, kept separate from the legacy
     * single-score SubmitVote body above rather than threading an if/else
     * through it — the validation and persistence shapes genuinely differ
     * (one score per nominee vs. one score per nominee per criterion).
     *
     * Same "score everything, or comment instead" semantics as the legacy
     * path: a nominee needs either all criteria scored 0-5, or a comment
     * explaining why they weren't (never a partial set of criteria).
     */
    private function submitRubricVote(Request $request, int $award_id, $award_program_id, $judgeId, $criteria, array $comments)
    {
        $criterionScores = (array) $request->input('criterion_scores', []);

        foreach ($criterionScores as $nomineeId => $scores) {
            $scores = array_filter((array) $scores, fn ($s) => trim((string) $s) !== '');
            $comment = trim((string) ($comments[$nomineeId] ?? ''));
            $nomineeName = Nominee::find($nomineeId)?->name ?? "nominee #$nomineeId";

            if (empty($scores) && $comment === '') {
                $request->session()->flash('danger', "Please score or add a comment for $nomineeName before submitting.");
                return redirect()->back()->withInput();
            }

            if (!empty($scores) && count($scores) < $criteria->count()) {
                $request->session()->flash('danger', "Please score every criterion for $nomineeName, or clear all scores and add a comment instead.");
                return redirect()->back()->withInput();
            }

            foreach ($scores as $criterionId => $score) {
                if (!ctype_digit((string) $score) || (int) $score < 0 || (int) $score > 5) {
                    $request->session()->flash('danger', "Scores for $nomineeName must be between 0 and 5.");
                    return redirect()->back()->withInput();
                }
            }
        }

        foreach ($criterionScores as $nomineeId => $scores) {
            $scores = array_filter((array) $scores, fn ($s) => trim((string) $s) !== '');
            $comment = trim((string) ($comments[$nomineeId] ?? ''));
            $cachedVotes = null;

            if (!empty($scores)) {
                $rollupPct = 0;

                foreach ($criteria as $criterion) {
                    $score = (int) $scores[$criterion->id];
                    $rollupPct += ($score / 5) * $criterion->weight_pct;

                    JudgeCriterionScore::create([
                        'judge_id' => $judgeId,
                        'award_id' => $award_id,
                        'nominee_id' => $nomineeId,
                        'criterion_id' => $criterion->id,
                        'score' => $score,
                    ]);
                }

                // Rescale the 0-100 rubric rollup back down to the legacy 0-10
                // scale so AwardResultsCalculator's /10 formula needs no
                // changes — see the comment on computeAwardResults().
                $cachedVotes = round($rollupPct / 10, 2);
            }

            JudgesVotes::create([
                'judge_id' => $judgeId,
                'award_id' => $award_id,
                'nominee_id' => $nomineeId,
                'nominee_name' => Nominee::find($nomineeId)?->name,
                'votes' => $cachedVotes,
                'comment' => $comment !== '' ? $comment : null,
            ]);
        }

        $awardProgramId = Hashids::connection('awardProgram')->decode($award_program_id)[0] ?? null;
        JudgeAuditLog::record(auth('admin')->user(), 'vote', $award_id, $awardProgramId);

        $request->session()->flash('success', 'Your vote has been submitted successfully.');
        return redirect()->back();
    }

    /**
     * Take the top 5 VoteCount rows (by voteCount, already sorted DESC) and
     * extend the cut past 5 to include anyone tied with 5th place.
     */
    private function topFiveWithTies($votes)
    {
        if ($votes->count() <= 5) {
            return $votes->values();
        }

        $fifthPlaceVotes = (int) $votes->slice(0, 5)->last()->voteCount;

        return $votes
            ->filter(fn ($vote) => (int) $vote->voteCount >= $fifthPlaceVotes)
            ->values();
    }
}
