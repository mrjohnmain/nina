<div class="widget nina-app nina-opening-hours" data-nina-hours="{{ json_encode($week) }}" data-time-zone="{{ config('app.timezone') }}"
    data-open-until="{{ __('nina::opening-hours.open-until') }}" data-open-until-midnight="{{ __('nina::opening-hours.open-until-midnight') }}" data-open-always="{{ __('nina::opening-hours.open-always') }}"
    data-closed-until="{{ __('nina::opening-hours.closed-until') }}" data-closed="{{ __('nina::opening-hours.closed') }}"
    data-today="{{ __('nina::opening-hours.today') }}" data-tomorrow="{{ __('nina::opening-hours.tomorrow') }}" data-days="{{ __('nina::opening-hours.days') }}">

    @include('nina::widget.partials.bar', ['icon' => 'clock', 'title' => __('nina::widget.opening-hours')])

    <div class="nina-app-body">

        <p class="nina-opening-hours-status" data-hours-status aria-live="polite" hidden></p>

        @include('nina::common.embed.opening-hours', ['reference' => $reference])

    </div>

</div>
