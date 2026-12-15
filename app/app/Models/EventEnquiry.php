<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventEnquiry extends Model
{
    // One list for the event, whichever region an admin has selected.
    protected $connection = 'mysql';

    protected $fillable = ['event', 'type', 'name', 'email', 'phone', 'organisation', 'job_title', 'country', 'details', 'wants_updates'];

    protected $casts = ['details' => 'array', 'wants_updates' => 'boolean'];

    /** Answers under the form's own labels, for the email and the admin page. */
    public function answers(): array
    {
        $fields = config("malawi_2027.forms.{$this->type}.fields", []);
        $answers = [];

        foreach ($this->details ?? [] as $name => $value) {
            $answers[$fields[$name][0] ?? $name] = $value;
        }

        return $answers + ['Wants event news by email' => $this->wants_updates ? 'Yes' : 'No'];
    }
}
