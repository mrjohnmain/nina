<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Home' }} | {{ config('app.name') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('vendor/mrjohnmain/nina/js/frontend.js') }}"></script>
    <script src="{{ asset('vendor/mrjohnmain/nina/js/vendor.js') }}"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('vendor/mrjohnmain/nina/css/vendor.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/mrjohnmain/nina/css/app.css') }}" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @yield('assets')

</head>
<body class="{{ $body_class ?? '' }}">
    <div id="app">

        @include('nina::common.menu')
        @include('nina::common.notices')

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    @include('nina::common.footer')

</body>
</html>
