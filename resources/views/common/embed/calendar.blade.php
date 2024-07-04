@if($calendar->google)

    @include('nina::common.embed.calendar.google')

@else

    @include('nina::common.embed.calendar.simple')

@endif