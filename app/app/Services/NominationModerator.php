<?php

namespace App\Services;

use App\Models\NominationSubmission;
use App\Models\Nominee;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NominationModerator
{
    public const MAX_AWARDS_PER_NOMINEE = 3;

    // Action => statuses it may be taken from.
    private const ALLOWED_FROM = [
        'review' => ['pending'],
        'approve' => ['pending', 'under_review'],
        'reject' => ['pending_consent', 'pending', 'under_review'],
        'reopen' => ['rejected'],
        'resend' => ['pending_consent'],
    ];

    public static function allows(string $action, NominationSubmission $submission): bool
    {
        return in_array($submission->status, self::ALLOWED_FROM[$action], true);
    }

    public static function startReview(NominationSubmission $submission, int $adminId): void
    {
        static::transition('review', $submission, $adminId, ['status' => 'under_review']);
    }

    public static function reject(NominationSubmission $submission, int $adminId, string $reason): void
    {
        static::transition('reject', $submission, $adminId, ['status' => 'rejected', 'review_note' => $reason]);
    }

    public static function reopen(NominationSubmission $submission, int $adminId): void
    {
        $awaitingConsent = $submission->is_third_party
            && !optional($submission->consent)->third_party_consent_confirmed_at;

        static::transition('reopen', $submission, $adminId, [
            'status' => $awaitingConsent ? 'pending_consent' : 'under_review',
            'review_note' => null,
        ]);
    }

    /**
     * Publishes the nominee. The status claim goes first because nominees is
     * MyISAM in Africa and Europe: a failed claim or cap check must stop
     * before anything is written there, as it couldn't be rolled back.
     */
    public static function approve(NominationSubmission $submission, int $adminId, string $name): void
    {
        DB::transaction(function () use ($submission, $adminId, $name) {
            static::transition('approve', $submission, $adminId, ['status' => 'approved']);

            $submission->update(['nominee_id' => static::publish($submission, trim($name))->id]);
        });
    }

    /**
     * Award ids a nominee already holds across the whole region. A nominee
     * has one row per sector, so a single row's award_ids isn't the total.
     */
    public static function awardIdsFor(int $awardProgramId, string $name): Collection
    {
        return static::nomineesNamed($awardProgramId, $name)
            ->flatMap(fn ($nominee) => json_decode($nominee->award_ids, true) ?? [])
            ->unique()
            ->values();
    }

    private static function publish(NominationSubmission $submission, string $name): Nominee
    {
        $awardId = (int) $submission->award_id;
        $nominees = static::nomineesNamed($submission->award_program_id, $name);

        $listed = $nominees->first(fn ($nominee) => in_array($awardId, json_decode($nominee->award_ids, true) ?? []));
        if ($listed) {
            return $listed;
        }

        if (static::awardIdsFor($submission->award_program_id, $name)->count() >= self::MAX_AWARDS_PER_NOMINEE) {
            throw new \DomainException("{$name} is already nominated for the maximum of " . self::MAX_AWARDS_PER_NOMINEE . ' awards in this region.');
        }

        $nominee = $nominees->firstWhere('sector_id', $submission->sector_id) ?? new Nominee([
            'name' => $name,
            'sector_id' => $submission->sector_id,
            'award_program_id' => $submission->award_program_id,
        ]);

        $nominee->award_ids = json_encode(array_merge(json_decode($nominee->award_ids ?? '[]', true) ?? [], [$awardId]));
        $nominee->save();

        return $nominee;
    }

    private static function nomineesNamed(int $awardProgramId, string $name): Collection
    {
        return Nominee::where('award_program_id', $awardProgramId)->where('name', trim($name))->get();
    }

    private static function transition(string $action, NominationSubmission $submission, int $adminId, array $changes): void
    {
        $updated = NominationSubmission::whereKey($submission->id)
            ->whereIn('status', self::ALLOWED_FROM[$action])
            ->update($changes + ['reviewed_by' => $adminId, 'reviewed_at' => now()]);

        if (!$updated) {
            throw new \DomainException('This nomination has already been updated. Please check its current status.');
        }

        $submission->refresh();
    }
}
