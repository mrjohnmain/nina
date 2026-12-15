@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('sidebar-content')

    <p>{!! Text::embed('calendar-show') !!}</p>

@endsection

@section('content')

    <div class="container">

        @include('nina::common.embed.calendar')

    </div>

@endsection
