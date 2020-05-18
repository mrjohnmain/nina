@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>{!! \MrJohnMain\Nina\Helpers\Text::embed('calendar-index') !!}</p>

@endsection

@section('assets')

    <link href="{{ asset('vendor/mrjohnmain/nina/css/calendar.css') }}" rel="stylesheet">
    <script src="{{ asset('vendor/mrjohnmain/nina/js/calendar.js') }}"></script>

@endsection

@section('content')

    <script type="text/javascript">

        $(document).ready(function() {

            @foreach($calendars as $calendar)

                $('#calendar-{{ $calendar->id }}').fullCalendar({
                    // put your options and callbacks here
                    defaultView: 'agendaWeek',
                    events : [
                        @foreach($calendar->activeAppointments as $appointment)
                            {
                                title : '{{ $appointment->name }}',
                                start : '{{ $appointment->start_at }}',
                                @if ($appointment->end_at)
                                        end: '{{ $appointment->end_at }}',
                                @endif
                            },
                        @endforeach
                    ],
                });

            @endforeach
        });

    </script>

    @foreach($calendars as $calendar)

        <div id="calendar-{{ $calendar->id }}"></div>

    @endforeach

@endsection
