@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="appointment-index-container">

    <h1>{{ $calendar->name }}</h1>

    <ul>

        @foreach($calendar->appointments as $appointment)

            <li>
                <a href="{{ route('calendar.appointment.show', [$calendar->id, $appointment->id]) }}">{{ $appointment->name }}</a>
            </li>

        @endforeach

    </ul>

</div>

@endsection
