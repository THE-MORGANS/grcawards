@extends('layouts.admin.master')

@section('title', 'Upload images')

@section('content')
<div class="adm-head">
    <h1>Upload images</h1>
    <p>Photos added here appear in the public gallery.</p>
</div>

<div class="card adm-narrow">
    <div class="card-body">
        <form action="{{ route('admin.UploadFiles') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="images">Photos</label>
                <input class="form-control" type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple required>
                <small class="text-muted">JPG, PNG, GIF or WebP, up to 10 MB each.</small>
            </div>
            <div class="mb-4">
                <label class="form-label" for="award_program">Edition</label>
                <select class="form-select" name="award_program" id="award_program">
                    @foreach($awardProgram->sortByDesc('year') as $program)
                    <option value="{{ $program->id }}">{{ $program->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>
</div>
@endsection
