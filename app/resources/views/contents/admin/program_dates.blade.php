@extends('layouts.admin.master')

@section('title', 'Program dates')

@section('style')
@include('contents.admin.nominations._style')
@endsection

@section('content')
<div class="nmq">
    <h1>Program dates</h1>
    <p class="nmq-sub">{{ $program->name }} &middot; {{ $region['label'] }} &middot; all times are UTC (now {{ now()->format('d M Y H:i') }})</p>

    @include('contents.admin.nominations._alerts')

    <form method="POST" action="{{ route('award.program.dates.update', $award_program) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="region" value="{{ $region['key'] }}">

        @foreach(\App\Services\CycleWindows::PHASES as $phase)
        @php $opens = "{$phase}_opens_at"; $closes = "{$phase}_closes_at"; @endphp
        <div class="nmq-card nmq-pad">
            <h3>{{ $phase === 'voting' ? 'Public voting' : ucfirst($phase) }}
                <span class="badge {{ $program->isOpen($phase) ? 'bg-success' : 'bg-secondary' }} ms-1">{{ $program->isOpen($phase) ? 'Open now' : 'Closed' }}</span>
            </h3>
            <div class="nmq-actions">
                <div>
                    <label class="form-label" for="{{ $opens }}">Opens</label>
                    <input class="form-control" type="datetime-local" id="{{ $opens }}" name="{{ $opens }}" value="{{ old($opens, optional($program->$opens)->format('Y-m-d\TH:i')) }}">
                </div>
                <div>
                    <label class="form-label" for="{{ $closes }}">Closes</label>
                    <input class="form-control" type="datetime-local" id="{{ $closes }}" name="{{ $closes }}" value="{{ old($closes, optional($program->$closes)->format('Y-m-d\TH:i')) }}">
                </div>
            </div>
        </div>
        @endforeach

        <div class="nmq-card nmq-pad">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="dates_confirmed" name="dates_confirmed" value="1" @if(old('_token') ? old('dates_confirmed') : $program->dates_confirmed) checked @endif>
                <label class="form-check-label" for="dates_confirmed"><b>These dates are confirmed</b></label>
            </div>
            <p class="text-muted mt-2 mb-0">Until this is ticked, everything stays closed and no dates are shown to the public. Once ticked, each phase opens and closes by itself. Untick it to close everything in this region straight away.</p>
        </div>

        <button type="submit" class="btn btn-primary">Save dates</button>
        <a class="btn btn-light" href="{{ route('award.programs') }}">Back</a>
    </form>
</div>
@endsection
