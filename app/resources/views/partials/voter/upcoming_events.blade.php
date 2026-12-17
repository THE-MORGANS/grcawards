@php($upcoming = \App\Services\UpcomingEvents::all())
@if($upcoming)
  <section class="band cream" id="upcoming">
    <div class="wrap">
      <h2 class="sec-title ev-title">Upcoming events</h2>
      <ul class="ev-list">
        @foreach($upcoming as $key => $event)
        <li>
          <p class="ev-when"><b>{{ $event['when'] }}</b>{{ $event['where'] }}</p>
          <div>
            <h3><a href="{{ route('event.show', $key) }}">{{ $event['theme'] }}</a></h3>
            <p>{{ $event['name'] }}</p>
            <p class="ev-format">{{ $event['format'] }}</p>
          </div>
          <a class="btn {{ $loop->first ? 'btn-navy' : 'btn-ghost' }}" href="{{ route('event.show', $key) }}" aria-label="See details: {{ $event['label'] }}">See details</a>
        </li>
        @endforeach
      </ul>
    </div>
  </section>
@endif
