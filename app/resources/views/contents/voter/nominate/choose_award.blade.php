@extends('contents.voter.nominate.layout')

@section('title', 'Nominate')
@section('heading', 'Choose an award')
@section('intro', 'Check the eligibility and judging criteria, then start your nomination.')

@section('content')
  <div class="nm-awards">
    @foreach($awards as $option)
      <article class="nm-award">
        <div class="nm-award-code">{{ $option->code }}</div>
        <h2 class="nm-card-title">{{ $option->name }}</h2>
        <p>{{ $option->description }}</p>

        <span class="criteria-label">Eligibility</span>
        <p class="criteria-text">{!! nl2br(e($option->criteria)) !!}</p>

        <span class="criteria-label">Judging criteria</span>
        <ul class="nm-rubric">
          @foreach($option->rubricCriteria as $criterion)
            <li><span>{{ $criterion->label }}</span><b>{{ (float) $criterion->weight_pct }}%</b></li>
          @endforeach
        </ul>

        <p class="criteria-text">
          <b>Assessment:</b>
          {{ $option->is_judges_only ? '100% independent judging.' : '75% independent judging; 25% verified public voting.' }}
        </p>

        <a class="btn btn-gold" href="{{ route('nominate.submission', [$region['key'], $category->hashid, $option->hashid]) }}">Nominate for this award →</a>
      </article>
    @endforeach
  </div>
@endsection
