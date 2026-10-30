<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('sb-admin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('sb-admin2/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/mobile.css') }}?v=1" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body id="page-top">
    <div id="navBackdrop"></div>
    <!-- Page Wrapper -->
    <div id="wrapper">

        {{-- Sidebar --}}
        @include('layouts.partials.sidebar')

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                {{-- Topbar --}}
                @include('layouts.partials.topbar')

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- /.container-fluid -->
            </div>

            {{-- Footer --}}
            @include('layouts.partials.footer')
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- SB Admin 2 JS -->
    <script src="{{ asset('sb-admin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb-admin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sb-admin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sb-admin2/js/sb-admin-2.min.js') }}"></script>
    <script>
        // Menu samping di HP: ☰ membuka/menutup laci; ketuk di luar atau pilih menu untuk menutup
        (function () {
            var b = document.body, mobile = function () { return window.innerWidth < 768; };
            document.getElementById('sidebarToggleTop').addEventListener('click', function (e) {
                if (mobile()) { b.classList.toggle('nav-open'); }
            });
            document.getElementById('navBackdrop').addEventListener('click', function () { b.classList.remove('nav-open'); });
            document.querySelectorAll('#accordionSidebar a').forEach(function (a) {
                a.addEventListener('click', function () { b.classList.remove('nav-open'); });
            });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { b.classList.remove('nav-open'); } });
            window.addEventListener('resize', function () { if (!mobile()) { b.classList.remove('nav-open'); } });
        })();
    </script>
    @stack('scripts')
</body>
</html>
