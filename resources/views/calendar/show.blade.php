@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>{!! \MrJohnMain\Nina\Helpers\Text::embed('calendar-show') !!}</p>

@endsection

@section('assets')

    <link href="{{ asset('vendor/mrjohnmain/nina/css/calendar.css') }}" rel="stylesheet">
    <script src="{{ asset('vendor/mrjohnmain/nina/js/calendar.js') }}"></script>

@endsection

@section('content')

    <script type="text/javascript">

        document.addEventListener('DOMContentLoaded', function() {

            var calendar_element = document.getElementById('calendar');

            var calendar = new Calendar(calendar_element, {
                plugins: [ dayGridPlugin, timeGridPlugin, listPlugin ],
                // put your options and callbacks here
                defaultView: 'timeGridWeek',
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

            calendar.render();
        });

    </script>

    <div class="container">
    
        <div id="calendar"></div>

    </div>

@endsection
