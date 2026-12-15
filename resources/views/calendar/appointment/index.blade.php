@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container appointment-index-container">

    <h1>{{ $calendar->name }}</h1>

    <ul class="list-unstyled">

        @forelse($appointments as $appointment)

            <li class="mb-2">
                <a href="{{ route('calendar.appointment.show', [$calendar->reference ?: $calendar->id, $appointment->id]) }}">{{ $appointment->name }}</a>
                @include('nina::calendar.appointment.when')
            </li>

        @empty

            <li>{{ __('nina::calendar.none') }}</li>

        @endforelse

    </ul>

</div>

@endsection
