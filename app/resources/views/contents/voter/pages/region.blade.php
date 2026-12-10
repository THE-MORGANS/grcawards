@extends('layouts.page')

@section('crumb')
  <a href="{{ route('regions.index') }}">Regional Editions</a> · {{ $region['label'] }}
@endsection
@section('heading')
  {{ $region['label'] }} <span class="ac">Awards &amp; Summit</span>
@endsection
@section('intro')
  Recognising excellence in governance, risk, compliance and financial crime prevention. This edition covers: {{ $coverage }}.
@endsection

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="grid g3">
      <div class="card">
        <h3>Nominations</h3>
        @if(config('nominations.open'))
          <p>Nominations for the 2027 awards are open.</p>
          <a class="btn btn-crimson btn-sm" style="margin-top:14px" href="{{ route('nominate.category', $region['key']) }}">Nominate Now</a>
        @else
          <p>Nominations for the 2027 awards are not open yet. Dates will be published here.</p>
          <a class="btn btn-navy btn-sm" style="margin-top:14px" href="{{ route('award.guidelines') }}">Read the Guidelines</a>
        @endif
      </div>
      <div class="card">
        <h3>Winners</h3>
        <p>See who has been recognised in previous editions.</p>
        <a class="btn btn-navy btn-sm" style="margin-top:14px" href="{{ route('show_all_winners') }}">Hall of Fame</a>
      </div>
      <div class="card">
        <h3>Speak, exhibit or sponsor</h3>
        <p>Share your expertise or partner with this edition. Event dates and venue will be announced.</p>
        <a class="btn btn-navy btn-sm" style="margin-top:14px" href="{{ route('show_contact') }}">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<section class="band cream">
  <div class="wrap">
    <div class="sec-eyebrow">2027 awards</div>
    <h2 class="sec-title">Award <span class="ac">categories.</span></h2>
    <div style="margin-top:24px">@include('contents.voter.pages._catalogue')</div>
  </div>
</section>
@endsection
