@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>{!! Text::embed('calendar-index') !!}</p>

@endsection

@section('content')

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="text/javascript">

        document.addEventListener('DOMContentLoaded', function() { window.nina.calendar().then(function() {

            @foreach($calendars as $calendar)

                var calendarElement{{ $calendar->id }} = document.getElementById('calendar-{{ $calendar->id }}');
                var calendar{{ $calendar->id }} = new Calendar(calendarElement{{ $calendar->id }}, {
                    plugins: [ classicThemePlugin, dayGridPlugin, timeGridPlugin, listPlugin ],
                    initialView: 'timeGridWeek',
                    events: [
                        @foreach($calendar->activeAppointments as $appointment)
                            {
                                title: @json($appointment->name),
                                start: @json($appointment->start_at),
                                @if ($appointment->end_at)
                                    end: @json($appointment->end_at),
                                @endif
                            },
                        @endforeach
                    ]
                });

                calendar{{ $calendar->id }}.render();

            @endforeach
        }); });

    </script>

    @foreach($calendars as $calendar)

        <div id="calendar-{{ $calendar->id }}"></div>

    @endforeach

@endsection
