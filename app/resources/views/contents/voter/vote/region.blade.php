@extends('layouts.page')

@section('title', 'Vote: ' . $region['label'])
@section('crumb')
  <a href="{{ route('vote.index') }}">Vote</a> · {{ $region['label'] }}
@endsection
@section('heading')
  Vote: <span class="ac">{{ $region['label'] }}</span>
@endsection
@section('intro', $program ? $program->phaseMessage('voting') : 'Voting is not open yet.')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/categories_new_theme.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/css/nominate_new_theme.css') }}?v=2">
<section class="band white">
  <div class="wrap">
    @if(session('vote_success'))<div class="alert-box alert-success" role="status">{{ session('vote_success') }}</div>@endif
    @if(session('vote_error'))<div class="alert-box alert-error" role="alert">{{ session('vote_error') }}</div>@endif

    @if(!$program || !$program->isOpen('voting'))
      <p class="nm-pending">Winners of previous editions are in the <a href="{{ route('show_all_winners') }}">Hall of Fame</a>.</p>
      <a href="{{ route('vote.index') }}">← All regions</a>

    @elseif(session('link_sent'))
      <div class="alert-box alert-success" role="status">
        <b>Check your email.</b>
        <p>We have sent you a link to start voting. It works for 24 hours.</p>
      </div>
      <a href="{{ route('vote.region', $region['key']) }}">Didn't get it? Try again</a>

    @elseif(!$voter)
      <form class="nm-form" method="POST" action="{{ route('vote.start', $region['key']) }}">
        @csrf
        <fieldset>
          <legend>Confirm your email</legend>
          <p class="nm-hint">We will email you a link to start voting. You can vote once for each award.</p>
          @include('contents.voter.nominate._field', ['name' => 'email', 'label' => 'Your email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email'])
          <div class="nm-field">
            <label for="captcha">Enter the code shown *</label>
            <p>{!! captcha_img() !!}</p>
            <input type="text" id="captcha" name="captcha" required autocomplete="off">
            @error('captcha')<p class="nm-error">{{ $message }}</p>@enderror
          </div>
          <label class="nm-check"><input type="checkbox" name="agree" value="1" required>
            <span>I accept the <a href="{{ route('show_policy') }}" target="_blank" rel="noopener">privacy policy</a> and
            <a href="{{ route('show_tc') }}" target="_blank" rel="noopener">terms and conditions</a>.</span></label>
          @error('agree')<p class="nm-error">{{ $message }}</p>@enderror
        </fieldset>
        <button type="submit" class="btn btn-gold" data-loading="Sending…">Email me a voting link →</button>
      </form>

    @elseif($categories->isEmpty())
      <p class="nm-pending">There are no nominees to vote for yet.</p>

    @else
      <p class="sec-intro">Voting as {{ $voter->email }}. You can vote once for each award, and votes can't be changed.</p>
      @foreach($categories as $category => $awards)
        <h2 class="sec-title" style="margin:34px 0 16px">{{ $category }}</h2>
        <div class="nm-awards">
          @foreach($awards as $award)
            @php $choice = $votes->get($award->id); @endphp
            <article class="nm-award" id="award-{{ $award->id }}">
              <h3 class="nm-card-title">{{ $award->name }}</h3>
              @if($choice)
                <p><b>You voted for {{ optional($award->ballot->firstWhere('id', $choice))->name ?? 'a nominee' }}.</b></p>
              @else
                <form method="POST" action="{{ route('vote.store', [$region['key'], $award->hashid]) }}" style="margin-top:14px">
                  @csrf
                  @foreach($award->ballot as $nominee)
                    <label class="nm-check"><input type="radio" name="nominee" value="{{ $nominee->hashid }}" required> {{ $nominee->name }}</label>
                  @endforeach
                  <button type="submit" class="btn btn-gold btn-sm" data-loading="Voting…">Vote</button>
                </form>
              @endif
            </article>
          @endforeach
        </div>
      @endforeach
    @endif
  </div>
</section>
@endsection
