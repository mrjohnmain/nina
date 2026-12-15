@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>{!! Text::embed('calendar-index') !!}</p>

@endsection

@section('content')

    <div class="container">

        @foreach($calendars as $calendar)

            <section class="mb-5">

                <h2><a href="{{ route('calendar.show', $calendar->reference ?: $calendar->id) }}">{{ $calendar->name }}</a></h2>

                @include('nina::common.embed.calendar')

            </section>

        @endforeach

    </div>

@endsection
