<?php

namespace App\Http\Controllers;

use App\Models\EventEnquiry;
use Illuminate\Http\Request;

class EventEnquiryController extends Controller
{
    public function index(Request $request)
    {
        $types = array_keys(config('malawi_2027.forms'));
        $type = in_array($request->query('type'), $types, true) ? $request->query('type') : null;

        return view('contents.admin.event_enquiries', [
            'types' => $types,
            'type' => $type,
            'counts' => EventEnquiry::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
            'enquiries' => EventEnquiry::when($type, fn ($query) => $query->where('type', $type))
                ->latest('id')->paginate(25)->withQueryString(),
        ]);
    }
}
