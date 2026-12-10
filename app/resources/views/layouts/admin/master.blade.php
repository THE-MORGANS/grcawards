<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.admin.head')
</head>

<body class="adm">
    <div class="wrapper">
        @include('partials.admin.sidebar')

        <div class="content-page">
            @include('partials.admin.topbar')

            <main class="content">
                @yield('content')
            </main>

            @include('partials.admin.footer')
        </div>
    </div>

    @include('partials.admin.scripts')
</body>

</html>
