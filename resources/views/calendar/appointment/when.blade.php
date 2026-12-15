<span class="text-muted d-block">
    @if($appointment->start_at)
        <time datetime="{{ $appointment->start_at->toIso8601String() }}">{{ $appointment->start_at->format('j M Y, H:i') }}</time>
        @if($appointment->end_at)
            &ndash; <time datetime="{{ $appointment->end_at->toIso8601String() }}">{{ $appointment->end_at->format($appointment->end_at->isSameDay($appointment->start_at) ? 'H:i' : 'j M Y, H:i') }}</time>
        @endif
    @endif
    @if($appointment->repeats)
        &middot; {{ __('nina::calendar.repeats.' . $appointment->repeats) }}
    @endif
</span>
