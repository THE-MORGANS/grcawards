@extends('layouts.page')

@section('title', $gallery['title'] . ' photos')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/galleries.css') }}?v=1">
@endsection
@section('crumb')
<a href="{{ route('show_pictures_categories') }}">Photo galleries</a> · {{ $gallery['title'] }}
@endsection
@section('heading', $gallery['title'])
@section('intro', $gallery['text'])

@section('content')
<section class="band white">
  <div class="wrap">
    <ul class="pg-photos">
      @foreach($gallery['photos'] as $photo)
      <li><a href="{{ $photo['url'] }}"><img src="{{ $photo['url'] }}" alt="{{ $photo['alt'] }}" @if($loop->index > 5) loading="lazy" @endif></a></li>
      @endforeach
    </ul>

    <nav class="pg-more" aria-label="Other galleries">
      <h2 class="sec-title">Other editions</h2>
      <div class="cta-row">
        @foreach($galleries as $other => $details)
        @if((string) $other !== $year)<a class="btn btn-ghost" href="{{ route('show_pictures', $other) }}">{{ $details['title'] }}</a>@endif
        @endforeach
      </div>
    </nav>
  </div>
</section>

<dialog class="pg-viewer" aria-label="Photo viewer">
  <img src="" alt="">
  <div class="pg-bar">
    <p aria-live="polite"></p>
    <div>
      <button type="button" data-step="-1">Previous</button>
      <button type="button" data-step="1" autofocus>Next</button>
      <button type="button" data-close>Close</button>
    </div>
  </div>
</dialog>
<script>
  // Opens photos over the page. Without this script each photo opens on its own.
  (function () {
    var links = Array.prototype.slice.call(document.querySelectorAll('.pg-photos a'));
    var viewer = document.querySelector('.pg-viewer');
    if (!viewer.showModal) return;
    var image = viewer.querySelector('img'), count = viewer.querySelector('p'), current = 0;

    function show(index) {
      current = (index + links.length) % links.length;
      image.src = links[current].href;
      image.alt = links[current].firstElementChild.alt;
      count.textContent = (current + 1) + ' of ' + links.length;
    }

    links.forEach(function (link, index) {
      link.addEventListener('click', function (event) {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        show(index);
        viewer.showModal();
      });
    });
    viewer.addEventListener('click', function (event) {
      if (event.target.dataset.step) show(current + Number(event.target.dataset.step));
      else if (event.target === viewer || 'close' in event.target.dataset) viewer.close();
    });
    viewer.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowLeft') show(current - 1);
      if (event.key === 'ArrowRight') show(current + 1);
    });
    viewer.addEventListener('close', function () { image.removeAttribute('src'); links[current].focus(); });
  })();
</script>
@endsection
