<?php

namespace App\Http\Controllers;

use App\Models\EventEnquiry;
use Illuminate\Http\Request;

class EventEnquiryController extends Controller
{
    public function index(Request $request)
    {
        $events = config('events');
        $event = isset($events[$request->query('event')]) ? $request->query('event') : null;

        $forms = $event ? $events[$event]['forms'] : array_merge(...array_column($events, 'forms'));
        $types = array_keys($forms);
        $type = in_array($request->query('type'), $types, true) ? $request->query('type') : null;

        $forEvent = fn () => EventEnquiry::when($event, fn ($query) => $query->where('event', $event));

        return view('contents.admin.event_enquiries', [
            'events' => $events,
            'event' => $event,
            'types' => $types,
            'type' => $type,
            'eventCounts' => EventEnquiry::selectRaw('event, count(*) as total')->groupBy('event')->pluck('total', 'event'),
            'counts' => $forEvent()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
            'enquiries' => $forEvent()->when($type, fn ($query) => $query->where('type', $type))
                ->latest('id')->paginate(25)->withQueryString(),
        ]);
    }
}
