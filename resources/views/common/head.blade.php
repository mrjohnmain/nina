    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php($site_name = Information::get('site-name', config('app.name')))

    <title>{{ $title ?? 'Home' }} | {{ $site_name }}</title>

    @vite('resources/js/nina-app.js')

    <meta property="og:site_name" content="{{ $site_name }}">
    <meta property="og:title" content="{{ $title ?? 'Home' }} | {{ $site_name }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('home') }}">
    <meta property="og:description" content="{{ Information::get('site-description') }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', config('nina.head.locale', 'en_GB')) }}">
    <meta property="og:image" content="{{ url(config('nina.head.image', 'images/logo/small.jpg')) }}">

    @foreach([57, 60, 72, 76, 114, 120, 144, 152, 180] as $size)
        <link rel="apple-touch-icon" sizes="{{ $size }}x{{ $size }}" href="/apple-icon-{{ $size }}x{{ $size }}.png">
    @endforeach

    <link rel="icon" type="image/png" sizes="192x192" href="/android-icon-192x192.png">

    @foreach([32, 96, 16] as $size)
        <link rel="icon" type="image/png" sizes="{{ $size }}x{{ $size }}" href="/favicon-{{ $size }}x{{ $size }}.png">
    @endforeach

    <link rel="manifest" href="/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
    <meta name="theme-color" content="{{ config('nina.head.theme-colour', '#ffffff') }}">

    @if(config('feed.feeds'))
        @include('feed::links')
    @endif
