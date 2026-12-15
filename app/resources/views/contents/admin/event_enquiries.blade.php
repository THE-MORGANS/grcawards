@extends('layouts.admin.master')
@section('title', 'Malawi 2027 enquiries')
@section('content')
<div class="adm-head">
    <h1>Malawi 2027 enquiries</h1>
    <p>Booking requests and enquiries sent from the conference pages. The same list shows in every region.</p>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn btn-sm {{ $type ? 'btn-light' : 'btn-primary' }}" href="{{ route('admin.event_enquiries') }}">All ({{ $counts->sum() }})</a>
    @foreach($types as $key)
    <a class="btn btn-sm {{ $key === $type ? 'btn-primary' : 'btn-light' }}" href="{{ route('admin.event_enquiries', ['type' => $key]) }}">{{ ucfirst($key) }} ({{ $counts[$key] ?? 0 }})</a>
    @endforeach
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Name</th><th>Contact</th><th>Organisation</th><th>Type</th><th>Received</th><th>Answers</th></tr></thead>
            <tbody>
                @forelse($enquiries as $enquiry)
                <tr>
                    <td><b>{{ $enquiry->name }}</b><br><span class="text-muted">{{ $enquiry->country }}</span></td>
                    <td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a><br>{{ $enquiry->phone }}</td>
                    <td>{{ $enquiry->organisation }}<br><span class="text-muted">{{ $enquiry->job_title }}</span></td>
                    <td>{{ ucfirst($enquiry->type) }}</td>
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
                <tr><td colspan="6">Nothing has been sent yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $enquiries->links('pagination::bootstrap-4') }}
@endsection
