<div class="widget nina-app nina-calendar-widget">

    @include('nina::widget.partials.bar', ['icon' => 'calendar-days', 'title' => $calendar->name ?: __('nina::widget.calendar')])

    <div class="nina-app-body">
        @include('nina::common.embed.calendar')
    </div>

</div>
