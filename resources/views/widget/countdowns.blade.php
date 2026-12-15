{? $id = \Illuminate\Support\Str::random(6) ?}
<div class="widget nina-app nina-countdowns" data-nina-countdowns="{{ $list }}"
    data-start-label="{{ __('nina::countdown.start') }}" data-stop-label="{{ __('nina::countdown.stop') }}"
    data-until-label="{{ __('nina::countdown.until-label') }}" data-for-label="{{ __('nina::countdown.for-label') }}"
    data-up-label="{{ __('nina::countdown.up-label') }}" data-finished-label="{{ __('nina::countdown.finished') }}">

    @include('nina::widget.partials.bar', ['icon' => 'stopwatch', 'title' => __('nina::widget.countdowns')])

    <p class="nina-app-needs-script" data-countdowns-needs-script>{{ __('nina::countdown.needs-script') }}</p>

    <div class="nina-app-body" data-countdowns-body hidden>

        <form class="nina-app-panel d-grid gap-3" data-countdowns-add data-need-time="{{ __('nina::countdown.need-time') }}" data-need-future="{{ __('nina::countdown.need-future') }}">

            <div class="nina-app-segments" role="radiogroup" aria-label="{{ __('nina::countdown.kind') }}">
                @foreach(['up' => 'up', 'duration' => 'for', 'until' => 'until'] as $kind => $label)
                    <input type="radio" name="kind" value="{{ $kind }}" id="nina-countdowns-{{ $id }}-{{ $kind }}" @checked($loop->first)>
                    <label for="nina-countdowns-{{ $id }}-{{ $kind }}">{{ __('nina::countdown.' . $label) }}</label>
                @endforeach
            </div>

            <div class="d-flex flex-wrap gap-2 align-items-end">
                <div class="flex-grow-1">
                    <label class="nina-app-label d-block" for="nina-countdowns-{{ $id }}-name">{{ __('nina::countdown.name') }}</label>
                    <input class="form-control" id="nina-countdowns-{{ $id }}-name" name="name" maxlength="80" placeholder="{{ __('nina::countdown.name-placeholder') }}" autocomplete="off" required>
                </div>

                <div data-countdowns-for hidden>
                    <span class="nina-app-label d-block">{{ __('nina::countdown.length') }}</span>
                    <div class="d-flex gap-1 align-items-center">
                        @foreach(['hours' => 99, 'minutes' => 59, 'seconds' => 59] as $unit => $most)
                            <label class="visually-hidden" for="nina-countdowns-{{ $id }}-{{ $unit }}">{{ __('nina::countdown.' . $unit) }}</label>
                            <input class="form-control nina-countdowns-unit" id="nina-countdowns-{{ $id }}-{{ $unit }}" name="{{ $unit }}" type="number" min="0" max="{{ $most }}" placeholder="{{ __('nina::countdown.' . $unit . '-short') }}" inputmode="numeric">
                            @if($unit !== 'seconds')<span aria-hidden="true">:</span>@endif
                        @endforeach
                    </div>
                </div>

                <div data-countdowns-until hidden>
                    <label class="nina-app-label d-block" for="nina-countdowns-{{ $id }}-target">{{ __('nina::countdown.when') }}</label>
                    <input class="form-control" id="nina-countdowns-{{ $id }}-target" name="target" type="datetime-local">
                </div>

                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-plus me-1" aria-hidden="true"></i>{{ __('nina::countdown.add') }}</button>
            </div>

            <p class="text-danger small mb-0" data-countdowns-error role="alert" hidden></p>
        </form>

        <ul class="nina-app-list" data-countdowns-list aria-live="polite"></ul>

        <p class="nina-app-empty" data-countdowns-empty>{{ __('nina::countdown.empty') }}</p>

    </div>

    <div class="nina-app-foot">{{ __('nina::countdown.kept') }}</div>

    <template data-countdowns-template>
        <li class="nina-app-row">
            <span class="nina-app-row-main">
                <span class="nina-app-row-name" data-countdown-name></span>
                <span class="nina-app-row-detail" data-countdown-detail></span>
            </span>
            <span class="nina-app-time" data-countdown-time role="timer"></span>
            <span class="nina-app-actions">
                <button class="nina-app-icon-button primary" type="button" data-countdown-action="toggle"><i class="fa-solid fa-play" data-icon="start" aria-hidden="true"></i><i class="fa-solid fa-pause" data-icon="stop" aria-hidden="true" hidden></i></button>
                <button class="nina-app-icon-button" type="button" data-countdown-action="reset" aria-label="{{ __('nina::countdown.reset') }}" title="{{ __('nina::countdown.reset') }}"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></button>
                <button class="nina-app-icon-button danger" type="button" data-countdown-action="remove" aria-label="{{ __('nina::countdown.remove') }}" title="{{ __('nina::countdown.remove') }}"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
            </span>
        </li>
    </template>

</div>
