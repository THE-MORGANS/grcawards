@extends('layouts.admin.master')
@section('title', 'Summit registrations')
@section('content')
<div class="adm-head">
    <h1>Summit registrations</h1>
    <p>{{ number_format($registered->total()) }} people registered</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Name</th><th>Contact</th><th>Company</th><th>Registered</th><th>Answers</th></tr>
            </thead>
            <tbody>
                @forelse ($registered as $person)
                <tr>
                    <td><b>{{ trim($person->first_name.' '.$person->last_name) }}</b></td>
                    <td>{{ $person->email }}<br>{{ $person->phone }}</td>
                    <td>{{ $person->company }}<br><span class="text-muted">{{ $person->role }}</span></td>
                    <td>{{ $person->created_at?->format('j M Y') }}</td>
                    <td>
                        <details class="adm-answers">
                            <summary>View answers</summary>
                            <dl>
                                @foreach ([
                                    'Nominated their firm for an award' => $person->award,
                                    'If not, why' => $person->reason,
                                    'How they heard about us' => $person->about_us,
                                    'What they expect' => $person->expectation,
                                    'Wants to be a speaker, contributor or partner' => $person->speaker,
                                ] as $question => $answer)
                                <dt>{{ $question }}</dt>
                                <dd>{{ filled($answer) ? $answer : 'Not answered' }}</dd>
                                @endforeach
                            </dl>
                        </details>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5">Nobody has registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $registered->links('pagination::bootstrap-4') }}
@endsection
