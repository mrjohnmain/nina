{{-- Drawn by NINA's calendar script, which loads only on pages with one --}}
<div class="nina-calendar" data-nina-calendar="{{ json_encode($calendar->embedOptions()) }}" aria-label="{{ $calendar->name }}" role="region">

    <noscript>
        @if(!$calendar->google)
            <a href="{{ route('calendar.appointment.index', $calendar->reference ?: $calendar->id) }}">{{ __('nina::calendar.list') }}</a>
        @endif
    </noscript>

</div>
