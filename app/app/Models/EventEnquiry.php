<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventEnquiry extends Model
{
    // One list for all events, whichever region an admin has selected.
    protected $connection = 'mysql';

    protected $fillable = ['event', 'type', 'name', 'email', 'phone', 'organisation', 'job_title', 'country', 'details', 'wants_updates'];

    protected $casts = ['details' => 'array', 'wants_updates' => 'boolean'];

    public function eventLabel(): string
    {
        return config("events.{$this->event}.label", $this->event);
    }

    /** Answers under the form's own labels, for the email and the admin page. */
    public function answers(): array
    {
        $fields = config("events.{$this->event}.forms.{$this->type}.fields", []);
        $answers = [];

        foreach ($this->details ?? [] as $name => $value) {
            $answers[$fields[$name][0] ?? $name] = is_array($value) ? implode("\n", $value) : $value;
        }

        return $answers + ['Wants event news by email' => $this->wants_updates ? 'Yes' : 'No'];
    }
}
