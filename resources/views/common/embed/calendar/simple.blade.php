<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="text/javascript">

    document.addEventListener('DOMContentLoaded', function() { window.nina.calendar().then(function() {

        var calendar_element = document.getElementById('calendar');

        var calendar = new Calendar(calendar_element, {
            plugins: [ classicThemePlugin, dayGridPlugin, timeGridPlugin, listPlugin ],
            // put your options and callbacks here
            initialView: 'timeGridWeek',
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
    }); });

</script>

<div class="container">

    <div id="calendar"></div>

</div>