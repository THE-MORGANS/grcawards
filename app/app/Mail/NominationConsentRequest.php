<?php

namespace App\Mail;

use App\Models\NominationSubmission;
use Illuminate\Mail\Mailable;

class NominationConsentRequest extends Mailable
{
    private NominationSubmission $submission;
    private string $regionLabel;
    private string $consentUrl;

    public function __construct(NominationSubmission $submission, string $regionLabel, string $consentUrl)
    {
        $this->submission = $submission;
        $this->regionLabel = $regionLabel;
        $this->consentUrl = $consentUrl;
    }

    public function build()
    {
        return $this->subject('Please confirm your awards nomination')
            ->view('emails.nomination_consent')
            ->with([
                'submission' => $this->submission,
                'regionLabel' => $this->regionLabel,
                'consentUrl' => $this->consentUrl,
            ]);
    }
}
