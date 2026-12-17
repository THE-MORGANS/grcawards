@extends('layouts.admin.master')

@section('title', 'Nominations')

@section('style')
@include('contents.admin.nominations._style')
@endsection

@section('content')
<div class="nmq">
    <h1>Nominations</h1>
    <p class="nmq-sub">{{ $region['label'] }}</p>

    @include('contents.admin.nominations._alerts')

    <div class="nmq-tabs">
        @foreach(\App\Models\NominationSubmission::STATUS_LABELS as $key => $label)
        <a class="btn btn-sm {{ $key === $status ? 'btn-primary' : 'btn-light' }}" href="{{ route('admin.nominations.index', [$award_program, 'status' => $key]) }}">
            {{ $label }} ({{ $counts[$key] ?? 0 }})
        </a>
        @endforeach
    </div>

    <div class="nmq-card">
        @if($submissions->isEmpty())
        <div class="nmq-empty">No nominations here.</div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Nominee</th><th>Award</th><th>Nominated by</th><th>Submitted</th><th></th></tr></thead>
                <tbody>
                    @foreach($submissions as $submission)
                    <tr>
                        <td><b>{{ $submission->nominee_name }}</b>@if($submission->isPossibleSpam()) <b class="text-danger">Possible spam</b>@endif<br><span class="text-muted">{{ ucfirst($submission->nominee_type) }}, {{ $submission->nominee_country }}</span></td>
                        <td>{{ optional($submission->award)->code }} {{ optional($submission->award)->name }}</td>
                        <td>{{ $submission->nominator_name }}</td>
                        <td>{{ optional($submission->submitted_at)->format('d M Y') }}</td>
                        <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.nominations.show', [$award_program, $submission->id]) }}">View</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($submissions->hasPages())<div class="nmq-pad">{{ $submissions->links('pagination::bootstrap-4') }}</div>@endif
        @endif
    </div>
</div>
@endsection
