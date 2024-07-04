@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>{!! Text::embed('calendar-show') !!}</p>

@endsection

@section('assets')

    <link href="{{ asset('vendor/mrjohnmain/nina/css/calendar.css') }}" rel="stylesheet">
    <script src="{{ asset('vendor/mrjohnmain/nina/js/calendar.js') }}"></script>

@endsection

@section('content')

    @include('nina::common.embed.calendar')

@endsection
