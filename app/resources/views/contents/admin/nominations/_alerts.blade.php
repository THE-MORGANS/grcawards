@foreach(['success', 'danger'] as $type)
    @if(session($type))<div class="alert alert-{{ $type }}" role="alert">{{ session($type) }}</div>@endif
@endforeach
@if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
