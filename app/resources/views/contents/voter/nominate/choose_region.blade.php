@extends('contents.voter.nominate.layout')

@section('title', 'Nominate')
@section('heading', 'Choose a regional edition')
@section('intro', 'Select the region where the achievement took place.')

@section('content')
  <div class="nm-grid">
    @foreach($regions as $option)
      <a class="nm-card" href="{{ route('nominate.category', $option['key']) }}">
        <span class="nm-card-title">{{ $option['label'] }}</span>
        <span class="nm-card-go">View categories →</span>
      </a>
    @endforeach
  </div>
@endsection
