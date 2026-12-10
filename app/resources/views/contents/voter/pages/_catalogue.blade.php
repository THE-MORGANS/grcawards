@if($categories->isEmpty())
  <p class="sec-intro">The award list will be published here soon.</p>
@else
  <div class="faq">
    @foreach($categories as $category)
      @php $awards = $category->sectors->flatMap->awards->sortBy('code'); @endphp
      <details {{ $loop->first ? 'open' : '' }}>
        <summary>{{ $category->name }} ({{ $awards->count() }} {{ \Illuminate\Support\Str::plural('award', $awards->count()) }})</summary>
        @foreach($awards as $award)
          <p><b>{{ $award->code }} · {{ $award->name }}</b><br>{{ $award->description }}</p>
        @endforeach
      </details>
    @endforeach
  </div>
@endif
