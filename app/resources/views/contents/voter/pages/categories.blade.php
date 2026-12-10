@extends('layouts.page')

@section('title', 'Award Categories')
@section('crumb', 'Award Categories')
@section('heading')
  Explore our global <span class="ac">award categories.</span>
@endsection
@section('intro', 'The awards recognise individuals, organisations, teams and institutions demonstrating exceptional achievements across GRC, financial crime prevention, internal audit, responsible innovation and institutional integrity.')

@section('content')
<section class="band white">
  <div class="wrap">
    <div class="sec-eyebrow">2027 awards</div>
    <h2 class="sec-title">Eight categories. <span class="ac">Up to 30 awards per region.</span></h2>
    <p class="sec-intro" style="margin-bottom:26px">Excellence is assessed through demonstrable achievement, effectiveness, integrity and measurable impact, taking account of organisational size and sector context.</p>
    @include('contents.voter.pages._catalogue')
    <div class="cta-row" style="margin-top:28px">
      <a class="btn btn-crimson" href="{{ route('regions.index') }}">Choose a Region</a>
      <a class="btn btn-navy" href="{{ route('award.guidelines') }}">Nomination Guidelines</a>
    </div>
  </div>
</section>
@endsection
