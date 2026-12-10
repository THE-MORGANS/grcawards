<meta charset="utf-8" />
<script src="{{ asset('assets/js/loading.js') }}?v=1" defer></script>
@php
    $seoPage = config('seo.pages')[optional(request()->route())->getName()] ?? [];
    $seoTitle = $seoTitle ?? $seoPage['title'] ?? null;
    $seoDescription = $seoDescription ?? $seoPage['description'] ?? config('seo.default_description');
@endphp
<title>@if($seoTitle){{ $seoTitle }}@else @yield('title') | GRC & FinCrime Prevention Awards & Summit @endif</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="{{ $seoDescription }}" />
@empty($private)
<link rel="canonical" href="{{ url()->current() }}" />
<meta property="og:title" content="@if($seoTitle){{ $seoTitle }}@else @yield('title')@endif" />
<meta property="og:description" content="{{ $seoDescription }}" />
<meta property="og:type" content="website" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:image" content="{{ asset('assets/images/grclogo.png') }}" />
@endempty
<meta content="GRC & FinCrime Prevention Awards & Summit" name="author" />
<!-- App favicon -->
<link rel="shortcut icon" href="https://res.cloudinary.com/the-morgans-consortium/image/upload/v1665490219/grcfincrimeawards/landing_page/grc_awards_summit_favicon_fmv96j.png">
<!-- =================== STYLE =================== -->
<!-- <link rel="stylesheet" type="text/css" href="{{asset('assets/css/slick.min.css')}}" /> -->
<link rel="stylesheet" href="{{asset('assets/css/bootstrap-grid.css')}}"/>
<link rel="stylesheet" href="{{asset('assets/css/icons.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/css/style.css')}}"/>
<link rel="stylesheet" href="{{asset('assets/css/modal.css')}}"/>
<meta name="facebook-domain-verification" content="v748fz4h238iy7i18idwpmlmk0kjct" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
@yield('style')