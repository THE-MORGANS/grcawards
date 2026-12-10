<script src="{{ asset('assets/js/jquery-2.2.4.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="{{ asset('assets/js/admin.js') }}?v=1"></script>
<script src="{{ asset('assets/js/loading.js') }}?v=1" defer></script>
<script>
    if (window.toastr) {
        toastr.options = { closeButton: true, progressBar: true, preventDuplicates: true, escapeHtml: true };
        @if(session('success'))
        toastr.success(@json(session('success')));
        @endif
        @if(session('danger') || session('error'))
        toastr.error(@json(session('danger') ?: session('error')));
        @endif
        @if($errors->any())
        toastr.error(@json($errors->first()));
        @endif
    }
</script>

@yield('scripts')
