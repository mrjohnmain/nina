<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('nina::common.head')

    @yield('head')

    @yield('assets')
</head>
<body class="{{ $body_class ?? '' }}">
    <div id="app">

        @include(view()->exists('common.menu') ? 'common.menu' : 'nina::common.menu')
        @include('nina::common.notices')

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    @include(view()->exists('common.footer') ? 'common.footer' : 'nina::common.footer')

    @include('nina::common.modal')

    @include('nina::common.analytics')
</body>
</html>
