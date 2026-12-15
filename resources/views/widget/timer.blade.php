{? $id = \Illuminate\Support\Str::random(6) ?}
<div class="widget nina-app nina-timer" data-nina-timer="{{ $reference }}" data-start-label="{{ __('nina::timer.start') }}" data-stop-label="{{ __('nina::timer.stop') }}">

    @include('nina::widget.partials.bar', ['icon' => 'business-time', 'title' => __('nina::widget.timer')])

    <p class="nina-app-needs-script" data-timer-needs-script>{{ __('nina::timer.needs-script') }}</p>

    <div class="nina-app-body" data-timer-body hidden>

        <div class="nina-app-panel d-flex justify-content-between align-items-end gap-2">
            <span>
                <span class="nina-app-label d-block">{{ __('nina::timer.total') }}</span>
                <span class="nina-app-display" data-timer-total>0:00:00</span>
            </span>
        </div>

        <form class="nina-app-add" data-timer-add>
            <label class="visually-hidden" for="nina-timer-{{ $reference }}-{{ $id }}-name">{{ __('nina::timer.name') }}</label>
            <input class="form-control" id="nina-timer-{{ $reference }}-{{ $id }}-name" name="name" maxlength="80" placeholder="{{ __('nina::timer.name') }}" autocomplete="off" required>
            <button class="btn btn-primary text-nowrap" type="submit"><i class="fa-solid fa-play me-1" aria-hidden="true"></i>{{ __('nina::timer.add') }}</button>
        </form>

        <ul class="nina-app-list" data-timer-list aria-live="polite"></ul>

        <p class="nina-app-empty" data-timer-empty>{{ __('nina::timer.empty') }}</p>

    </div>

    <div class="nina-app-foot">{{ __('nina::timer.kept') }}</div>

    <template data-timer-template>
        <li class="nina-app-row">
            <span class="nina-app-row-main"><span class="nina-app-row-name" data-timer-name></span></span>
            <span class="nina-app-time" data-timer-time role="timer">0:00:00</span>
            <span class="nina-app-actions">
                <button class="nina-app-icon-button primary" type="button" data-timer-action="toggle" data-timer-toggle><i class="fa-solid fa-play" data-icon="start" aria-hidden="true"></i><i class="fa-solid fa-pause" data-icon="stop" aria-hidden="true" hidden></i></button>
                <button class="nina-app-icon-button" type="button" data-timer-action="reset" aria-label="{{ __('nina::timer.reset') }}" title="{{ __('nina::timer.reset') }}"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></button>
                <button class="nina-app-icon-button danger" type="button" data-timer-action="remove" aria-label="{{ __('nina::timer.remove') }}" title="{{ __('nina::timer.remove') }}"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
            </span>
        </li>
    </template>

</div>
