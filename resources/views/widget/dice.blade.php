<div class="widget nina-app nina-dice" data-nina-dice="{{ $notation }}" data-none-label="{{ __('nina::dice.none') }}" data-roll-label="{{ __('nina::dice.roll') }}">

    @include('nina::widget.partials.bar', ['icon' => 'dice', 'title' => __('nina::widget.dice')])

    <p class="nina-app-needs-script" data-dice-needs-script>{{ __('nina::dice.needs-script') }}</p>

    <div class="nina-app-body" data-dice-body hidden>

        <div class="nina-dice-pick">

            <div class="nina-dice-palette" role="group" aria-label="{{ __('nina::dice.choose') }}" @if(!$choose) hidden @endif>
                @foreach([4, 6, 8, 10, 12, 20, 100] as $sides)
                    <button type="button" class="nina-dice-add" data-dice-add="{{ $sides }}" aria-label="{{ __('nina::dice.add', ['die' => 'D' . $sides]) }}" title="{{ __('nina::dice.add', ['die' => 'D' . $sides]) }}">
                        <span class="nina-die" data-die-picture></span>
                        <span class="nina-dice-add-name">D{{ $sides }}</span>
                        <span class="nina-dice-add-count" data-dice-count hidden>0</span>
                    </button>
                @endforeach
            </div>

            <div class="nina-dice-controls">
                <button type="button" class="nina-dice-roll" data-dice-roll><i class="fa-solid fa-dice" aria-hidden="true"></i></button>
                @if($choose)
                    <button type="button" class="nina-app-icon-button" data-dice-clear aria-label="{{ __('nina::dice.clear') }}" title="{{ __('nina::dice.clear') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                @endif
            </div>

        </div>

        <p class="nina-dice-summary nina-app-muted mb-0" data-dice-summary></p>

        <div class="nina-dice-result">
            <div class="nina-dice-landed" data-dice-tray></div>
            <div class="nina-dice-total" data-dice-total-box>
                <span class="nina-dice-total-label">{{ __('nina::dice.total') }}</span>
                <span class="nina-dice-total-value" data-dice-total>&ndash;</span>
            </div>
        </div>

        <p class="nina-app-muted small mb-0" data-dice-breakdown></p>
        <p class="visually-hidden" aria-live="polite" data-dice-announce></p>

    </div>

    <details class="nina-app-foot nina-dice-history-box">
        <summary>{{ __('nina::dice.history') }}</summary>
        <ol class="nina-dice-history" data-dice-history></ol>
    </details>

</div>
