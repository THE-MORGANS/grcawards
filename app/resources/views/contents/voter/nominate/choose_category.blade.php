@extends('contents.voter.nominate.layout')

@section('title', 'Nominate')
@section('heading', 'Choose a category')
@section('intro', 'Select the category that best fits the nominee.')

@section('content')
  <div class="nm-grid">
    @foreach($categories as $option)
      <a class="nm-card" href="{{ route('nominate.award', [$region['key'], $option->hashid]) }}">
        <span class="nm-card-title">{{ $option->name }}</span>
        <span class="nm-card-text">{{ $option->description }}</span>
        <span class="nm-card-go">{{ $option->awards_count }} {{ \Illuminate\Support\Str::plural('award', $option->awards_count) }} →</span>
      </a>
    @endforeach
  </div>
@endsection
