@extends('layouts.admin.master')

@section('title', 'Activation history')

@section('style')
@include('contents.admin.nominations._style')
@endsection

@section('content')
<div class="nmq">
    <h1>Activation history</h1>
    <p class="nmq-sub">{{ $program->name }} &middot; {{ $region['label'] }} &middot; currently {{ $program->status ? 'active' : 'inactive' }}</p>

    <div class="nmq-card">
        @if($history->isEmpty())
        <div class="nmq-empty">No changes recorded yet.</div>
        @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Date</th><th>Change</th><th>By</th><th>Reason</th></tr></thead>
                <tbody>
                    @foreach($history as $entry)
                    <tr>
                        <td class="text-nowrap">{{ $entry->created_at->format('d M Y H:i') }}</td>
                        <td>{{ ucfirst($entry->action) }}</td>
                        <td>{{ optional($admins->get($entry->admin_id))->fullname ?? 'Unknown' }}</td>
                        <td style="white-space: pre-line; overflow-wrap: anywhere;">{{ $entry->reason }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
