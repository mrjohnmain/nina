<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Scripts -->
    <script src="{{ asset('vendor/mrjohnmain/nina/js/app.js') }}"></script>
    <script src="{{ asset('vendor/mrjohnmain/nina/js/vendor.js') }}"></script>
    <script src="{{ asset('vendor/mrjohnmain/nina/js/admin.js') }}"></script>

    <!-- Styles -->
    <link href="{{ asset('vendor/mrjohnmain/nina/css/vendor.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/mrjohnmain/nina/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/mrjohnmain/nina/css/admin.css') }}" rel="stylesheet">

    @yield('assets')

</head>
<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        @include('nina::admin.common.menu')

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                @include('nina::admin.common.top-menu')

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <div class="row justify-content-center">
                        <div class="col-md-8">

                            @yield('content')

                        </div>

                        <div class="col-md-4">

                            @include('nina::admin.common.sidebar')

                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>

            @include('nina::admin.common.footer')

        </div>

    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

</body>

</html>
