{{-- The admin area's Vue pages, which are in resources/assets/js/panel --}}
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $page['props']['title'] ?? 'Administration' }} | {{ config('app.name') }}</title>

    @include('nina::admin.common.theme')

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/js/nina-panel.js')
</head>
<body class="panel">
    @inertia
</body>
</html>
