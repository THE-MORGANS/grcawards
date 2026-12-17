@extends('layouts.admin.master')

@section('title', 'Nomination')

@section('style')
@include('contents.admin.nominations._style')
@endsection

@php
    $can = fn ($action) => \App\Services\NominationModerator::allows($action, $submission);
    $actionUrl = fn ($action) => route('admin.nominations.update', [$award_program, $submission->id, $action]);
    $max = \App\Services\NominationModerator::MAX_AWARDS_PER_NOMINEE;
@endphp

@section('content')
<div class="nmq">
    <p><a href="{{ route('admin.nominations.index', [$award_program, 'status' => $submission->status]) }}">← Back to nominations</a></p>
    <h1>{{ $submission->nominee_name }}</h1>
    <p class="nmq-sub">
        {{ optional($submission->award)->code }} {{ optional($submission->award)->name }} · {{ $region['label'] }} ·
        <b>{{ \App\Models\NominationSubmission::STATUS_LABELS[$submission->status] ?? $submission->status }}</b>
    </p>

    @include('contents.admin.nominations._alerts')

    @if($submission->isPossibleSpam())
    <div class="alert alert-warning">
        <b>Possible spam</b><br>A hidden box that people can't see was filled in. Spam robots do this, but a browser's autofill can too, so please check whether the nomination is genuine.
        @if($submission->status === 'pending_consent') No consent email was sent automatically. If it is genuine, send it under “Decision” below.@endif
    </div>
    @endif

    @if($submission->reviewed_at || ($submission->review_note && !$submission->isPossibleSpam()))
    <div class="nmq-card nmq-pad nmq-text">
        @if($submission->reviewed_at)Last updated by {{ optional($reviewer)->fullname ?? 'an admin' }} on {{ $submission->reviewed_at->format('d M Y, H:i') }}.@endif
        @if($submission->review_note && !$submission->isPossibleSpam())<br><b>Rejection reason:</b> {!! nl2br(e($submission->review_note)) !!}@endif
    </div>
    @endif

    @if($submission->conduct_disclosure)
    <div class="alert alert-warning">
        <b>Disclosed regulatory, legal or conduct matters</b><br>{!! nl2br(e($submission->conduct_disclosure)) !!}
    </div>
    @endif

    <div class="nmq-card nmq-pad">
        <h3>Nominee</h3>
        <dl class="nmq-dl">
            <dt>Type</dt><dd>{{ ucfirst($submission->nominee_type) }}</dd>
            <dt>Job title</dt><dd>{{ $submission->nominee_designation ?: '—' }}</dd>
            <dt>Organisation</dt><dd>{{ $submission->nominee_organisation ?: '—' }}</dd>
            <dt>Country</dt><dd>{{ $submission->nominee_country }}</dd>
            <dt>Category</dt><dd>{{ optional($submission->category)->name }}</dd>
            <dt>Awards held</dt><dd>{{ $heldAwards }} of {{ $max }} in this region, under this exact name</dd>
        </dl>
    </div>

    <div class="nmq-card nmq-pad">
        <h3>Nominated by</h3>
        <dl class="nmq-dl">
            <dt>Name</dt><dd>{{ $submission->nominator_name }}</dd>
            <dt>Email</dt><dd>{{ $submission->nominator_email }}</dd>
            <dt>Phone</dt><dd>{{ $submission->nominator_phone ?: '—' }}</dd>
            <dt>Submitted</dt><dd>{{ optional($submission->submitted_at)->format('d M Y, H:i') }}</dd>
            @if($submission->is_third_party)
            <dt>Nominee's consent</dt>
            <dd>
                @if(optional($submission->consent)->third_party_consent_confirmed_at)
                Confirmed {{ $submission->consent->third_party_consent_confirmed_at }}
                @else
                Not yet given ({{ $submission->nominee_email }})
                @endif
            </dd>
            @endif
        </dl>
    </div>

    <div class="nmq-card nmq-pad nmq-text"><h3>Profile</h3>{!! nl2br(e($submission->profile_text)) !!}</div>
    <div class="nmq-card nmq-pad nmq-text"><h3>Nomination statement</h3>{!! nl2br(e($submission->statement_text)) !!}</div>

    <div class="nmq-card nmq-pad nmq-text">
        <h3>Achievements</h3>
        <ol class="mb-0">@foreach($submission->achievements as $achievement)<li>{{ $achievement->description }}</li>@endforeach</ol>
    </div>

    <div class="nmq-card nmq-pad nmq-text">
        <h3>Documents</h3>
        @forelse($submission->documents as $document)
        <div><a href="{{ route('admin.nominations.document', [$award_program, $document->id]) }}"><i class="mdi mdi-download"></i> {{ $document->original_filename ?: 'Document' }}</a></div>
        @empty
        None.
        @endforelse
    </div>

    <div class="nmq-card nmq-pad">
        <h3>Decision</h3>

        @if($submission->status === 'pending_consent')
        <p class="nmq-text">This can't be approved until the nominee gives their consent.</p>
        <form method="POST" action="{{ $actionUrl('resend') }}" class="mb-4" style="max-width:480px;">
            @csrf <input type="hidden" name="region" value="{{ $region['key'] }}">
            <label class="form-label" for="email">Nominee's email</label>
            <input class="form-control mb-2" type="email" id="email" name="email" maxlength="191" required value="{{ old('email', $submission->nominee_email) }}">
            <button class="btn btn-primary">{{ $submission->isPossibleSpam() ? 'Send consent email' : 'Send consent email again' }}</button>
        </form>
        @elseif($submission->status === 'approved')
        <p class="nmq-text mb-0">Approved. The nominee is now listed for this award.</p>
        @endif

        @if($can('review'))
        <form method="POST" action="{{ $actionUrl('review') }}" class="mb-3">
            @csrf <input type="hidden" name="region" value="{{ $region['key'] }}">
            <button class="btn btn-light">Mark as under review</button>
        </form>
        @endif

        <div class="nmq-actions">
            @if($can('approve'))
            <form method="POST" action="{{ $actionUrl('approve') }}">
                @csrf <input type="hidden" name="region" value="{{ $region['key'] }}">
                <label class="form-label" for="name">Publish nominee as</label>
                <input class="form-control" id="name" name="name" maxlength="191" required value="{{ old('name', $submission->nominee_name) }}">
                <p class="text-muted mt-1" style="font-size:12.5px;">Use the same spelling across awards so the {{ $max }}-award limit counts correctly.</p>
                <button class="btn btn-success">Approve and publish</button>
            </form>
            @endif
            @if($can('reject'))
            <form method="POST" action="{{ $actionUrl('reject') }}">
                @csrf <input type="hidden" name="region" value="{{ $region['key'] }}">
                <label class="form-label" for="reason">Reason for rejecting</label>
                <textarea class="form-control mb-2" id="reason" name="reason" rows="3" maxlength="2000" required>{{ old('reason') }}</textarea>
                <button class="btn btn-danger">Reject</button>
            </form>
            @endif
        </div>

        @if($can('reopen'))
        <form method="POST" action="{{ $actionUrl('reopen') }}">
            @csrf <input type="hidden" name="region" value="{{ $region['key'] }}">
            <button class="btn btn-light">Reopen this nomination</button>
        </form>
        @endif
    </div>
</div>
@endsection
