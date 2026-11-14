<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Home' }} | {{ config('app.name') }}</title>

    <!-- Scripts -->
    @vite('nina-config/.generated/app.js')

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->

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
