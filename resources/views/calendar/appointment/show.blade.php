@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container appointment-show-container">

    <h1>{{ $appointment->name }}</h1>

    <p>@include('nina::calendar.appointment.when')</p>

    {!! $appointment->content_parsed !!}

    @if($appointment->bookable && $appointment->active && $calendar->active)
        {!! Widget::booking($appointment->id) !!}
    @endif

    <p><a href="{{ route('calendar.show', $calendar->reference ?: $calendar->id) }}">{{ $calendar->name }}</a></p>

</div>

@endsection
