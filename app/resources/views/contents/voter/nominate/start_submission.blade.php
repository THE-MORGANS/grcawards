@extends('contents.voter.nominate.layout')

@section('title', 'Nominate')
@section('heading', 'Your nomination')
@section('intro', $award->name)

@section('content')
  <p class="nm-pending">Nominations for this award are not open yet. Please check back soon.</p>
  <a href="{{ route('nominate.award', [$region['key'], $category->hashid]) }}">← Choose a different award</a>
@endsection
