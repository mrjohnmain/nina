@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>{!! Text::embed('calendar-show') !!}</p>

@endsection

@section('content')

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="text/javascript">


        document.addEventListener('DOMContentLoaded', function() { window.nina.calendar().then(function() {

            var calendar_element = document.getElementById('calendar');

            var calendar = new Calendar(calendar_element, {
                plugins: [ classicThemePlugin, googleCalendarPlugin, dayGridPlugin, listPlugin, timeGridPlugin ],
                googleCalendarApiKey: '{{ $calendar->google_api_key }}',
                initialView: 'dayGridMonth',
                events: {
                    googleCalendarId: '{{ $calendar->google_calendar_id }}',
                    className: 'gcal-event event-toggle {{ $calendar->google_show_title ? '' : 'no-title' }}'
                },
                eventClick: function(info) {
                    info.jsEvent.preventDefault();

                    var content = dayjs(info.event.start).format('H:mm') + ' - ' + dayjs(info.event.end).format('H:mm');

                    @if($calendar->google_show_title)

                        content = info.event.title + "\n" + content;

                    @endif

                    info.el.classList.add('nina-calendar-event');

                    new bootstrap.Popover(info.el, {
                        content: content,
                        placement: 'top'
                    });

                    return false;
                },
            });

            calendar.render();

            $(document).on('click', '.day-view', function() {
                calendar.changeView('timeGridDay');
            });

            $(document).on('click', '.month-view', function() {
                calendar.changeView('dayGridMonth');
            });

            $('body').on('click', function (e) {
                if (!$(e.target).hasClass('event-toggle') && $(e.target).parents('.event-toggle').length == 0) {
                    document.querySelectorAll('.nina-calendar-event').forEach(function(event) {
                        bootstrap.Popover.getInstance(event)?.hide();
                    });
                }
            });
        }); });

    </script>

    <div class="container">

        <div class="fc text-end mb-3">

            <span class=" nobr">

                <button class="month-view fc-button fc-button-primary">Month View</button>

                <button class="day-view fc-button fc-button-primary">Day View</button>

            </span>

        </div>
    
        <div id="calendar"></div>

    </div>

@endsection
