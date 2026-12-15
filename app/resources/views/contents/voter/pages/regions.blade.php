@extends('layouts.page')

@section('title', 'Regional Editions')
@section('crumb', 'Regional Editions')
@section('heading')
  One global platform. <span class="ac">Four regional editions.</span>
@endsection
@section('intro', 'Select your regional edition to discover award categories, nominations, events, speaking and sponsorship.')

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="grid g2">
      @foreach($regions as $region)
        <a class="card" href="{{ route('regions.show', $region['key']) }}">
          <h3>{{ $region['label'] }}</h3>
          <p>{{ $coverage[$region['key']] ?? '' }}</p>
          <p style="margin-top:12px;font-weight:600;color:var(--accent-ink)">Explore this edition →</p>
        </a>
      @endforeach
    </div>
    <p class="sec-intro" style="margin-top:28px">Each edition presents up to 30 awards and uses the same eligibility rules, independent assessment and integrity checks. Organisations working in several regions may enter distinct achievements in each.</p>
  </div>
</section>
@endsection
