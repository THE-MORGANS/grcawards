@if(empty($categories))
  <p class="no-nominees" style="margin-top:30px">No winners on record for {{ $year }} yet.</p>
@else
  <div class="cat-group">
    @foreach($categories as $catIndex => $category)
      <div class="cat-item {{ $loop->first ? 'active' : '' }}">
        <button type="button" class="cat-header" aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
          aria-controls="aw-content-{{ $year }}-{{ $catIndex }}" onclick="toggleAwCatAccordion(event, this)">
          <span class="cat-title">{{ $category['category'] }}</span>
          <span class="cat-icon">▾</span>
        </button>

        <div id="aw-content-{{ $year }}-{{ $catIndex }}" class="cat-content">
          <div class="cat-inner">
            <div class="sector-grid">
              @foreach($category['sectors'] as $sector)
                <div class="sector-card">
                  <div class="sector-name">{{ $sector['sector'] === '(General)' ? 'Awards' : $sector['sector'] }}</div>

                  @foreach($sector['awards'] as $award)
                    <div class="award-item">
                      <div class="aw-award-head">
                        <div class="award-name">{{ $award['award'] !== '' ? $award['award'] : 'Special Recognition' }}</div>
                      </div>

                      <div class="winner-row">
                        @foreach($award['winners'] as $winner)
                          @if($winner['withheld'] ?? false)
                            <span class="winner-chip winner-chip-withheld">
                              <span class="winner-name">{{ $winner['name'] }}</span>
                            </span>
                          @else
                            <span class="winner-chip">
                              @if($winner['image'])
                                <img src="{{ \Illuminate\Support\Str::startsWith($winner['image'], ['http://', 'https://']) ? $winner['image'] : asset($winner['image']) }}"
                                  alt="" loading="lazy"
                                  onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <span class="avatar-fallback" style="display:none">{{ strtoupper(substr($winner['name'], 0, 1)) }}</span>
                              @else
                                <span class="avatar-fallback">{{ strtoupper(substr($winner['name'], 0, 1)) }}</span>
                              @endif
                              <span class="winner-name">{{ $winner['name'] }}</span>
                            </span>
                          @endif
                        @endforeach
                      </div>
                    </div>
                  @endforeach
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endif
