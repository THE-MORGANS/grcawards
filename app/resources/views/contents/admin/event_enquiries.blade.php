@extends('layouts.admin.master')
@section('title', 'Event enquiries')
@section('content')
<div class="adm-head">
    <h1>Event enquiries</h1>
    <p>Booking requests and enquiries sent from the event pages. The same list shows in every region.</p>
</div>

<div class="d-flex flex-wrap gap-2 mb-3" role="group" aria-label="Event">
    <a class="btn btn-sm {{ $event ? 'btn-light' : 'btn-primary' }}" href="{{ route('admin.event_enquiries') }}">All events ({{ $eventCounts->sum() }})</a>
    @foreach($events as $key => $details)
    <a class="btn btn-sm {{ $key === $event ? 'btn-primary' : 'btn-light' }}" href="{{ route('admin.event_enquiries', ['event' => $key]) }}">{{ $details['label'] }} ({{ $eventCounts[$key] ?? 0 }})</a>
    @endforeach
</div>
<div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Type of enquiry">
    <a class="btn btn-sm {{ $type ? 'btn-light' : 'btn-primary' }}" href="{{ route('admin.event_enquiries', array_filter(['event' => $event])) }}">All types ({{ $counts->sum() }})</a>
    @foreach($types as $name)
    <a class="btn btn-sm {{ $name === $type ? 'btn-primary' : 'btn-light' }}" href="{{ route('admin.event_enquiries', array_filter(['event' => $event, 'type' => $name])) }}">{{ ucfirst($name) }} ({{ $counts[$name] ?? 0 }})</a>
    @endforeach
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Name</th><th>Contact</th><th>Organisation</th><th>Event</th><th>Type</th><th>Received</th><th>Answers</th></tr></thead>
            <tbody>
                @forelse($enquiries as $enquiry)
                <tr>
                    <td><b>{{ $enquiry->name }}</b><br><span class="text-muted">{{ $enquiry->country }}</span></td>
                    <td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a><br>{{ $enquiry->phone }}</td>
                    <td>{{ $enquiry->organisation }}<br><span class="text-muted">{{ $enquiry->job_title }}</span></td>
                    <td>{{ $enquiry->eventLabel() }}</td>
                    <td>{{ ucfirst($enquiry->type) }}@if($enquiry->isPossibleSpam())<br><b class="text-danger">Possible spam</b>@endif</td>
                    <td>{{ $enquiry->created_at->format('j M Y') }}</td>
                    <td>
                        <details class="adm-answers">
                            <summary>View answers</summary>
                            <dl>
                                @foreach($enquiry->answers() as $label => $value)
                                <dt>{{ $label }}</dt>
                                <dd style="white-space:pre-line">{{ $value }}</dd>
                                @endforeach
                            </dl>
                        </details>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7">Nothing has been sent yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $enquiries->links('pagination::bootstrap-4') }}
@endsection
