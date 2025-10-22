<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable" data-theme="default" data-theme-colors="default">

<head>
    @include('layouts.partials.landing.head')
</head>

<body data-bs-spy="scroll" data-bs-target="#navbar-example">

    <div class="layout-wrapper landing">

        @include('layouts.partials.landing.navbar')

        <main style="flex: 1 0 auto;">
            @yield('content')
        </main>

        @include('layouts.partials.landing.footer')

    </div>
    @include('layouts.partials.landing.scripts')
</body>

</html>
