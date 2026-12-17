<?php

namespace App\Mail;

use App\Models\EventEnquiry;
use Illuminate\Mail\Mailable;

class EventEnquiryReceived extends Mailable
{
    private EventEnquiry $enquiry;

    public function __construct(EventEnquiry $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    public function build()
    {
        return $this->subject(($this->enquiry->isPossibleSpam() ? 'Possible spam: ' : '') . "{$this->enquiry->eventLabel()} {$this->enquiry->type}: {$this->enquiry->name}")
            ->replyTo($this->enquiry->email, $this->enquiry->name)
            ->view('emails.event_enquiry')
            ->with(['enquiry' => $this->enquiry]);
    }
}
