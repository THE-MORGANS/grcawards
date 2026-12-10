<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RemiderMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $data;
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this->from('event@grcfincrimeawards.com', 'GRC & Financial Crime Prevention Awards')
            ->subject($this->data['subject'])
            ->view('contents.mails.reminderMail')
            ->with('data', $this->data);

        if (!empty($this->data['attachment'])) {
            $mail->attach($this->data['attachment'], ['as' => 'GRC Awards.pdf', 'mime' => 'application/pdf']);
        }

        return $mail;
    }
}
