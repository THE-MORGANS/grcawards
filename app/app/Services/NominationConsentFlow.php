<?php

namespace App\Services;

use App\Mail\NominationConsentRequest;
use App\Models\NominationConsent;
use App\Models\NominationSubmission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NominationConsentFlow
{
    /**
     * Emails the nominee a fresh link; any earlier link stops working. Only
     * the token's hash is stored. Returns false if the email couldn't be
     * sent, which must not lose the nomination: admins can resend.
     */
    public static function send(NominationSubmission $submission, array $region): bool
    {
        $token = Str::random(64);
        $submission->consent()->updateOrCreate([], ['third_party_consent_token' => static::hash($token)]);

        try {
            Mail::to($submission->nominee_email)->send(new NominationConsentRequest(
                $submission,
                $region['label'],
                route('nominate.consent', [$region['key'], $token])
            ));
        } catch (\Throwable $e) {
            report($e);
            return false;
        }

        return true;
    }

    public static function find(string $token): ?NominationSubmission
    {
        $consent = NominationConsent::where('third_party_consent_token', static::hash($token))->first();

        return $consent ? $consent->submission : null;
    }

    public static function accept(NominationSubmission $submission): bool
    {
        return static::respond($submission, ['status' => 'pending'], function () use ($submission) {
            $submission->consent()->update(['third_party_consent_confirmed_at' => now()]);
        });
    }

    public static function decline(NominationSubmission $submission): bool
    {
        return static::respond($submission, ['status' => 'rejected', 'review_note' => 'The nominee declined.']);
    }

    // Only the first answer counts, and an admin's rejection can't be undone from the link.
    private static function respond(NominationSubmission $submission, array $changes, ?callable $then = null): bool
    {
        return DB::transaction(function () use ($submission, $changes, $then) {
            $updated = NominationSubmission::whereKey($submission->id)->where('status', 'pending_consent')->update($changes);

            if ($updated && $then) {
                $then();
            }

            return (bool) $updated;
        });
    }

    private static function hash(string $token): string
    {
        return hash('sha256', $token);
    }
}
