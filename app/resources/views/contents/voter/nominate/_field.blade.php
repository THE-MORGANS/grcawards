@php
  $type = $type ?? 'text';
  $required = $required ?? false;
  $max = $max ?? 191;
@endphp
<div class="nm-field">
  <label for="{{ $name }}">{{ $label }}{{ $required ? ' *' : '' }}</label>
  @isset($hint)<p class="nm-hint">{{ $hint }}</p>@endisset
  @if($type === 'textarea')
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" maxlength="{{ $max }}"
      @isset($words) data-words="{{ $words }}" @endisset @if($required) required @endif>{{ old($name) }}</textarea>
  @else
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" maxlength="{{ $max }}"
      @isset($autocomplete) autocomplete="{{ $autocomplete }}" @endisset @if($required) required @endif>
  @endif
  @error($name)<p class="nm-error">{{ $message }}</p>@enderror
</div>
