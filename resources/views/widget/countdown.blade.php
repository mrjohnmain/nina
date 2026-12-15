<div class="widget nina-app nina-countdown" data-nina-countdown="{{ $target->toIso8601String() }}">

    @include('nina::widget.partials.bar', ['icon' => 'hourglass-half', 'title' => $label ?: __('nina::widget.countdown')])

    <div class="nina-app-body">

        {{-- The time itself, for anyone without JavaScript and for screen readers --}}
        <p class="nina-app-muted mb-0">
            <time datetime="{{ $target->toIso8601String() }}">{{ $target->format('l j F Y, H:i') }}</time>
            @if($url) &middot; <a href="{{ $url }}">{{ __('nina::countdown.details') }}</a>@endif
        </p>

        <div class="nina-countdown-parts" aria-hidden="true">
            @foreach(['days', 'hours', 'minutes', 'seconds'] as $unit)
                <span class="nina-countdown-part"><span class="nina-countdown-number" data-countdown-part="{{ $unit }}">&ndash;</span><span class="nina-countdown-unit">{{ __('nina::countdown.' . $unit) }}</span></span>
            @endforeach
        </div>

        <p class="fw-bold mb-0" data-countdown-done hidden>{{ __('nina::countdown.done') }}</p>

    </div>

</div>
