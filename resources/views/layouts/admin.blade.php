<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | {{ config('app.name') }}</title>

    {{-- Before anything is drawn, so that a dark page does not flash white --}}
    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        (function() {
            var theme = null;
            try { theme = localStorage.getItem('nina-admin-theme'); } catch(e) {}
            document.documentElement.setAttribute('data-bs-theme', theme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
        })();
    </script>

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/js/nina-admin.js')

    @yield('assets')

</head>
<body class="admin">

    <a class="visually-hidden-focusable admin-skip" href="#admin-content">Skip to the page</a>

    {? $areas = \MrJohnMain\Nina\Library\AdminMenu::areas($user) ?}

    @include('nina::admin.common.header')

    @yield('prefix')

    <main id="admin-content" class="admin-main">

        <div class="admin-title">

            <div>
                <h1>{{ $title }}</h1>

                @if(\Illuminate\Support\Facades\Lang::has('nina::' . \Route::currentRouteName()))
                    <p>{!! __('nina::' . \Route::currentRouteName()) !!}</p>
                @endif
            </div>

            @hasSection('sidebar-actions')
                <div class="admin-actions">
                    @yield('sidebar-actions')
                </div>
            @endif

        </div>

        @hasSection('sidebar-links')
            <div class="admin-links">
                @yield('sidebar-links')
            </div>
        @endif

        <div class="admin-columns">

            <div class="admin-content">
                @yield('content')
            </div>

            @hasSection('aside')
                <aside class="admin-aside">
                    @yield('aside')
                </aside>
            @endif

        </div>

        @hasSection('sidebar-content')
            <div class="form-text admin-notes">
                @yield('sidebar-content')
            </div>
        @endif

    </main>

    @yield('postfix')

    @include('nina::admin.common.footer')

</body>
</html>
