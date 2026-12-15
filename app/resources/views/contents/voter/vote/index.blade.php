@extends('layouts.page')

@section('title', 'Vote')
@section('crumb', 'Vote')
@section('heading')
  Public <span class="ac">voting</span>
@endsection
@section('intro', 'Choose the regional edition you want to vote in.')

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="grid g4">
      @foreach($regions as $region)
        <a class="card" href="{{ route('vote.region', $region['key']) }}">
          <h3>{{ $region['label'] }}</h3>
          <p>{{ $region['program'] ? $region['program']->phaseMessage('voting') : 'Voting is not open yet.' }}</p>
          @if($region['program'] && $region['program']->isOpen('voting'))
            <p style="margin-top:10px;font-weight:600;color:var(--accent-ink)">Vote now →</p>
          @endif
        </a>
      @endforeach
    </div>
  </div>
</section>
@endsection
