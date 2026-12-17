@extends('contents.voter.events.layout')
@section('heading', 'Register your interest')
@section('intro', 'Whether you want to meet business leaders, exhibit your solutions, explore partnerships or contribute your expertise, tell us how you would like to take part.')

@section('body')
<section class="band white">
  <div class="wrap home-split">
    <div class="mw-text">
      <h2 class="sec-title">Expression of interest</h2>
      <p>Registering your interest is free. It does not confirm an event booking, membership, exhibition stand, speaking appointment or award nomination.</p>
      <p>Questions? Email <a href="mailto:{{ $event['email'] }}">{{ $event['email'] }}</a>.</p>
    </div>
    @include('contents.voter.events._form', ['type' => 'interest', 'preset' => ['interests' => request()->query('for')]])
  </div>
</section>
@endsection
