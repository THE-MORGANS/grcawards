@extends('layouts.page')

@section('title', 'Photo galleries')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/galleries.css') }}?v=1">
@endsection
@section('crumb')
<a href="{{ route('show_press') }}">Media Centre</a> · Photo galleries
@endsection
@section('heading', 'Photo galleries')
@section('intro', 'Photographs from past editions of the awards and summit.')

@section('content')
<section class="band white">
  <div class="wrap">
    <ul class="pg-editions">
      @foreach($galleries as $year => $gallery)
      <li>
        <a href="{{ route('show_pictures', $year) }}">
          <img src="{{ $gallery['photos'][0]['url'] }}" alt="" @if(!$loop->first) loading="lazy" @endif>
          <h2>{{ $gallery['title'] }}</h2>
          <p>{{ count($gallery['photos']) }} photos</p>
        </a>
      </li>
      @endforeach
    </ul>
  </div>
</section>
@endsection
