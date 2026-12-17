@php
  $form = $event['forms'][$type];
  $autofill = ['name' => 'name', 'email' => 'email', 'phone' => 'tel', 'organisation' => 'organization', 'job_title' => 'organization-title', 'country' => 'country-name'];
@endphp
<div id="form" class="mw-form">
  @if(session('enquiry_sent'))
  <div class="mw-note" role="status"><p>{{ session('enquiry_sent') }}</p></div>
  @else
  @if($errors->any())
  <div class="mw-note is-error" role="alert">
    <b>Please correct the following:</b>
    <ul>@foreach(array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach</ul>
  </div>
  @endif
  <form method="POST" action="{{ route('event.enquire', [$key, $type]) }}">
    @csrf
    <div class="mw-trap" aria-hidden="true">
      <label for="mw-leave-blank">Leave this empty</label>
      <input type="text" id="mw-leave-blank" name="leave_blank" tabindex="-1" autocomplete="off" data-1p-ignore data-lpignore="true">
    </div>
    @foreach($form['fields'] as $name => $field)
    @php
      [$label, $kind, $required] = $field;
      $options = in_array($kind, ['select', 'checks'], true) ? $field[3] : [];
      $hint = $options ? null : ($field[3] ?? null);
      $value = old($name, $preset[$name] ?? ($name === 'delegates' ? 1 : ''));
    @endphp
    @if($kind === 'checks')
    <fieldset class="mw-field wide mw-checks">
      <legend>{{ $label }} <span>Choose all that apply.</span></legend>
      @foreach($options as $option)
      <label class="mw-check"><input type="checkbox" name="{{ $name }}[]" value="{{ $option }}" @if(in_array($option, (array) $value, true)) checked @endif><span>{{ $option }}</span></label>
      @endforeach
      @error($name)<p class="mw-error">{{ $message }}</p>@enderror
    </fieldset>
    @continue
    @endif
    <div class="mw-field {{ $kind === 'textarea' ? 'wide' : '' }}">
      <label for="mw-{{ $name }}">{{ $label }}@unless($required) <span>(optional)</span>@endunless</label>
      @if($hint)<p id="mw-{{ $name }}-hint">{{ $hint }}</p>@endif
      @if($kind === 'select')
      <select id="mw-{{ $name }}" name="{{ $name }}" @if($required) required @endif>
        <option value="">Choose…</option>
        @foreach($options as $option)<option value="{{ $option }}" @if($value === $option) selected @endif>{{ $option }}</option>@endforeach
      </select>
      @elseif($kind === 'textarea')
      <textarea id="mw-{{ $name }}" name="{{ $name }}" rows="4" maxlength="3000" @if($hint) aria-describedby="mw-{{ $name }}-hint" @endif @if($required) required @endif>{{ $value }}</textarea>
      @else
      <input type="{{ $kind }}" id="mw-{{ $name }}" name="{{ $name }}" value="{{ $value }}" @if($kind === 'number') min="1" max="300" @else maxlength="191" @endif
        @isset($autofill[$name]) autocomplete="{{ $autofill[$name] }}" @endisset @if($hint) aria-describedby="mw-{{ $name }}-hint" @endif @if($required) required @endif>
      @endif
      @error($name)<p class="mw-error">{{ $message }}</p>@enderror
    </div>
    @endforeach
    <div class="mw-field wide">
      <label class="mw-check"><input type="checkbox" name="privacy" value="1" required @if(old('privacy')) checked @endif>
        <span>I agree to my details being used to deal with this request, as described in the <a href="{{ route('show_policy') }}" target="_blank" rel="noopener">privacy policy</a>.</span></label>
      <label class="mw-check"><input type="checkbox" name="updates" value="1" @if(old('updates')) checked @endif>
        <span>Email me news about this event (optional).</span></label>
    </div>
    <button type="submit" class="btn btn-navy" data-loading="Sending…">{{ $form['submit'] }}</button>
  </form>
  @endif
</div>
