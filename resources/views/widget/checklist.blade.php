{? $id = \Illuminate\Support\Str::random(6) ?}
<div class="widget nina-app nina-checklist" id="nina-checklist-{{ $reference }}-{{ $id }}" data-nina-checklist="{{ $reference }}" data-progress-label="{{ __('nina::checklist.progress') }}" data-empty-label="{{ __('nina::checklist.empty') }}">

    @include('nina::widget.partials.bar', ['icon' => 'list-check', 'title' => __('nina::widget.checklist')])

    <p class="nina-app-needs-script" data-checklist-needs-script>{{ __('nina::checklist.needs-script') }}</p>

    <div class="nina-app-body" data-checklist-body hidden>

        <div>
            <div class="nina-checklist-progress">
                <span class="fw-bold" data-checklist-progress aria-live="polite"></span>
                <button class="btn btn-sm btn-link p-0" type="button" data-checklist-clear>{{ __('nina::checklist.clear') }}</button>
            </div>
            <div class="progress" role="presentation"><div class="progress-bar" data-checklist-bar style="width: 0%"></div></div>
        </div>

        <form class="nina-app-add" data-checklist-add>
            <label class="visually-hidden" for="nina-checklist-{{ $reference }}-{{ $id }}-text">{{ __('nina::checklist.item') }}</label>
            <input class="form-control" id="nina-checklist-{{ $reference }}-{{ $id }}-text" name="text" maxlength="200" placeholder="{{ __('nina::checklist.item') }}" autocomplete="off" required>
            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-plus me-1" aria-hidden="true"></i>{{ __('nina::checklist.add') }}</button>
        </form>

        <ul class="nina-app-list" data-checklist-list></ul>

    </div>

    <div class="nina-app-foot">{{ __('nina::checklist.kept') }}</div>

    <template data-checklist-template>
        <li class="nina-app-row">
            <input class="form-check-input" type="checkbox" data-checklist-done>
            <label class="nina-app-row-main nina-app-row-name mb-0" data-checklist-text></label>
            <span class="nina-app-actions">
                <button class="nina-app-icon-button" type="button" data-checklist-action="up" aria-label="{{ __('nina::checklist.up') }}" title="{{ __('nina::checklist.up') }}"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i></button>
                <button class="nina-app-icon-button" type="button" data-checklist-action="down" aria-label="{{ __('nina::checklist.down') }}" title="{{ __('nina::checklist.down') }}"><i class="fa-solid fa-arrow-down" aria-hidden="true"></i></button>
                <button class="nina-app-icon-button danger" type="button" data-checklist-action="remove" aria-label="{{ __('nina::checklist.remove') }}" title="{{ __('nina::checklist.remove') }}"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
            </span>
        </li>
    </template>

</div>
