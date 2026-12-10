<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\NominationDocument;
use App\Models\NominationSubmission;
use App\Services\NominationConsentFlow;
use App\Services\NominationModerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NominationModerationController extends Controller
{
    public function index(Request $request, $award_program)
    {
        $counts = NominationSubmission::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $status = $request->query('status', 'pending');
        abort_unless(in_array($status, NominationSubmission::STATUSES, true), 404);

        return view('contents.admin.nominations.index', [
            'award_program' => $award_program,
            'region' => $request->attributes->get('resolved_region'),
            'submissions' => NominationSubmission::with('award')->where('status', $status)->orderBy('submitted_at')->paginate(20)->withQueryString(),
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function show(Request $request, $award_program, int $submission)
    {
        $submission = NominationSubmission::with(['award', 'category', 'achievements', 'documents', 'consent'])->findOrFail($submission);

        return view('contents.admin.nominations.show', [
            'award_program' => $award_program,
            'region' => $request->attributes->get('resolved_region'),
            'submission' => $submission,
            'heldAwards' => NominationModerator::awardIdsFor($submission->award_program_id, $submission->nominee_name)->count(),
            'reviewer' => $submission->reviewed_by ? Admin::on('mysql')->find($submission->reviewed_by) : null,
        ]);
    }

    public function update(Request $request, $award_program, int $submission, string $action)
    {
        // Ids repeat across regions, so a tab left open through a region
        // switch would otherwise act on a different nomination.
        $region = $request->attributes->get('resolved_region');
        if ($request->input('region') !== $region['key']) {
            return redirect()->route('admin.nominations.index', $award_program)
                ->with('danger', "Nothing was changed: you have since switched to {$region['label']}.");
        }

        $data = $request->validate([
            'name' => [$action === 'approve' ? 'required' : 'nullable', 'string', 'max:191'],
            'reason' => [$action === 'reject' ? 'required' : 'nullable', 'string', 'max:2000'],
            'email' => [$action === 'resend' ? 'required' : 'nullable', 'email', 'max:191'],
        ]);

        $submission = NominationSubmission::findOrFail($submission);
        $adminId = Auth::guard('admin')->id();

        try {
            switch ($action) {
                case 'review':
                    NominationModerator::startReview($submission, $adminId);
                    break;
                case 'approve':
                    NominationModerator::approve($submission, $adminId, $data['name']);
                    break;
                case 'reject':
                    NominationModerator::reject($submission, $adminId, trim($data['reason']));
                    break;
                case 'reopen':
                    NominationModerator::reopen($submission, $adminId);
                    break;
                case 'resend':
                    return $this->resendConsent($award_program, $submission, $data['email'], $region);
            }
        } catch (\DomainException $e) {
            return back()->with('danger', $e->getMessage());
        }

        return redirect()->route('admin.nominations.show', [$award_program, $submission->id])->with('success', 'Nomination updated.');
    }

    private function resendConsent($award_program, NominationSubmission $submission, string $email, array $region)
    {
        if (!NominationModerator::allows('resend', $submission)) {
            throw new \DomainException('This nomination is not waiting for consent.');
        }
        if (strcasecmp($email, $submission->nominator_email) === 0) {
            throw new \DomainException('The nominee\'s email must be different from the nominator\'s.');
        }

        $submission->update(['nominee_email' => $email]);
        $sent = NominationConsentFlow::send($submission, $region);

        return redirect()->route('admin.nominations.show', [$award_program, $submission->id])
            ->with($sent ? 'success' : 'danger', $sent ? "Consent email sent to {$email}." : 'The email could not be sent. Please try again later.');
    }

    public function document($award_program, int $document)
    {
        $document = NominationDocument::findOrFail($document);
        $disk = Storage::disk(config('nominations.documents_disk'));

        abort_unless($disk->exists($document->path), 404);

        return $disk->download($document->path, 'nomination-' . $document->nomination_submission_id . '-' . ($document->sort_order + 1) . '.' . pathinfo($document->path, PATHINFO_EXTENSION));
    }
}
