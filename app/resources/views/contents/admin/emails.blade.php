@extends('layouts.admin.master')

@section('title', 'Send email')

@section('content')
<div class="adm-head">
    <h1>Send email</h1>
    <p>Write to people you choose, or to everyone who registered for the summit.</p>
</div>

<div class="card adm-narrow">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.sendUserEmail', request()->route('award_program')) }}" enctype="multipart/form-data" id="email-form" data-registered="{{ $registered }}">
            @csrf
            <fieldset class="mb-3">
                <legend class="form-label">Send to</legend>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="to" id="to-list" value="list" {{ old('to', 'list') === 'list' ? 'checked' : '' }}>
                    <label class="form-check-label" for="to-list">These email addresses</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="to" id="to-registered" value="registered" {{ old('to') === 'registered' ? 'checked' : '' }}>
                    <label class="form-check-label" for="to-registered">Everyone registered for the summit ({{ number_format($registered) }} people)</label>
                </div>
            </fieldset>

            <div class="mb-3" id="emails-row">
                <label class="form-label" for="emails">Email addresses</label>
                <textarea name="emails" id="emails" class="form-control @error('emails') is-invalid @enderror" rows="3">{{ old('emails') }}</textarea>
                <small class="text-muted">Put a comma between addresses.</small>
                @error('emails')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="subject">Subject</label>
                <input type="text" class="form-control @error('subject') is-invalid @enderror" name="subject" id="subject" value="{{ old('subject') }}" required maxlength="200" autocomplete="off">
                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="content">Message</label>
                <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="10" required>{{ old('content') }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="attachment">PDF attachment (optional)</label>
                <input type="file" accept="application/pdf" class="form-control @error('attachment') is-invalid @enderror" name="attachment" id="attachment">
                @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-primary" data-loading="Sending…">Send email</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        var form = document.getElementById('email-form'), all = document.getElementById('to-registered');
        function sync() { document.getElementById('emails-row').hidden = all.checked; }
        form.addEventListener('change', sync);
        sync();
        form.addEventListener('submit', function (e) {
            if (all.checked && !confirm('Send this email to all ' + form.dataset.registered + ' people registered for the summit?')) e.preventDefault();
        });
    })();
</script>
@endsection
