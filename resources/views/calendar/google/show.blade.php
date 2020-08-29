@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>{!! Text::embed('calendar-show') !!}</p>

@endsection

@section('assets')

    <link href="{{ asset('vendor/mrjohnmain/nina/css/calendar.css') }}" rel="stylesheet">
    <script src="{{ asset('vendor/mrjohnmain/nina/js/calendar.js') }}"></script>

@endsection

@section('content')

    <script type="text/javascript">


        $(function() {

            var calendar_element = document.getElementById('calendar');

            var calendar = new Calendar(calendar_element, {
                plugins: [ googleCalendarPlugin, dayGridPlugin, listPlugin, timeGridPlugin ],
                googleCalendarApiKey: '{{ $calendar->google_api_key }}',
                initialView: 'dayGridMonth',
                events: {
                    googleCalendarId: '{{ $calendar->google_calendar_id }}',
                    className: 'gcal-event event-toggle {{ $calendar->google_show_title ? '' : 'no-title' }}'
                },
                eventClick: function(info) {
                    info.jsEvent.preventDefault();

                    var content = moment(info.event.start).format('H:mm') + ' - ' + moment(info.event.end).format('H:mm');

                    @if($calendar->google_show_title)

                        content = info.event.title + "\n" + content;

                    @endif

                    $(info.el).popover({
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
                    $('.popover').popover('hide');
                }
            });
        });

    </script>

    <div class="container">

        <div class="fc text-right margin-bottom">

            <span class=" nobr">

                <button class="month-view fc-button fc-button-primary">Month View</button>

                <button class="day-view fc-button fc-button-primary">Day View</button>

            </span>

        </div>
    
        <div id="calendar"></div>

    </div>

@endsection
