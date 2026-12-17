<?php

namespace App\Services;

class UpcomingEvents
{
    /**
     * Questions every event form starts with.
     * Field: [label, type, required, options or hint]
     */
    public const PERSON = [
        'name' => ['Full name', 'text', true],
        'organisation' => ['Organisation', 'text', true],
        'job_title' => ['Job title', 'text', true],
        'email' => ['Email address', 'email', true],
        'phone' => ['Telephone number', 'tel', true, 'Include the country code.'],
        'country' => ['Country of residence', 'text', true],
    ];

    /** Events that haven't finished yet, soonest first and undated ones last, keyed by address. */
    public static function all(): array
    {
        $events = array_filter(config('events', []), fn ($event) => ($event['ends'] ?? $event['date']) >= today()->toDateString());
        uasort($events, fn ($a, $b) => ($a['date'] ?? '9999') <=> ($b['date'] ?? '9999'));

        return $events;
    }
}
