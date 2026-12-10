<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class VotingLink extends Mailable
{
    private string $regionLabel;
    private string $votingUrl;

    public function __construct(string $regionLabel, string $votingUrl)
    {
        $this->regionLabel = $regionLabel;
        $this->votingUrl = $votingUrl;
    }

    public function build()
    {
        return $this->subject('Your awards voting link')
            ->view('emails.voting_link')
            ->with(['regionLabel' => $this->regionLabel, 'votingUrl' => $this->votingUrl]);
    }
}
