<head>

    @include('layouts.template.head')

</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">
        {{-- ini bagian header --}}
        @include('layouts.template.header')

        <!-- removeNotificationModal -->
        {{-- ini bagian remove-notifikasi.blade --}}
        @include('layouts.template.remove-notifikasi')
        <!-- /.modal -->
        <!-- ========== App Menu ========== -->
        {{-- ini bagian sidebar --}}
        @include('layouts.template.sidebar')
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                {{-- ini bagian isi konten --}}
                @yield('content')
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            {{-- ini adalah footer --}}
            @include('layouts.template.footer')
        </div>
        <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->

    <!--start back-to-top-->

    <!--end back-to-top-->

    <!--preloader-->
    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    {{-- ini adalah bagian script --}}
    {{-- include external script files (plugins, app.js, etc.) --}}
    @include('layouts.template.script')

    <script>
        // small inline handler (keeps current fallback toggle)
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebarMenu');
            const toggleBtn = document.getElementById('topnav-hamburger-icon');
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function() {
                    console.log('Hamburger clicked! (inline fallback)');
                    // keep simple class toggle as a fallback if app.js isn't active
                    sidebar.classList.toggle('d-none');
                });
            } else {
                console.log('Sidebar or Hamburger button not found');
            }
        });
    </script>

</body>

</html>
