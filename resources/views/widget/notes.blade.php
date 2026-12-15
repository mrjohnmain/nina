{? $id = \Illuminate\Support\Str::random(6) ?}
<div class="widget nina-app nina-notes" data-nina-notes="{{ $reference }}" data-saved-label="{{ __('nina::notes.saved') }}" data-not-saved-label="{{ __('nina::notes.not-saved') }}"
    data-delete-confirm="{{ __('nina::notes.delete-confirm') }}" data-untitled-label="{{ __('nina::notes.untitled') }}">

    @include('nina::widget.partials.bar', ['icon' => 'note-sticky', 'title' => __('nina::widget.notes')])

    <p class="nina-app-needs-script" data-notes-needs-script>{{ __('nina::notes.needs-script') }}</p>

    <div class="nina-notes-body" data-notes-body hidden>

        <div class="nina-notes-index">
            <button class="btn btn-primary w-100" type="button" data-notes-new><i class="fa-solid fa-plus me-1" aria-hidden="true"></i>{{ __('nina::notes.new') }}</button>
            <ul class="nina-notes-list" data-notes-list aria-label="{{ __('nina::notes.label') }}"></ul>
            <p class="nina-app-empty" data-notes-empty>{{ __('nina::notes.empty') }}</p>
        </div>

        <div class="nina-notes-editor" data-notes-editor hidden>
            <label class="visually-hidden" for="nina-notes-{{ $reference }}-{{ $id }}-title">{{ __('nina::notes.title') }}</label>
            <input class="form-control nina-notes-title" id="nina-notes-{{ $reference }}-{{ $id }}-title" placeholder="{{ __('nina::notes.title') }}" autocomplete="off" data-notes-title>
            <label class="visually-hidden" for="nina-notes-{{ $reference }}-{{ $id }}">{{ __('nina::notes.label') }}</label>
            <textarea class="form-control nina-notes-text" id="nina-notes-{{ $reference }}-{{ $id }}" rows="10" placeholder="{{ __('nina::notes.placeholder') }}" data-notes-text></textarea>
            <div class="nina-notes-status">
                <span><span data-notes-status aria-live="polite"></span> <span data-notes-length></span></span>
                <button class="nina-app-icon-button danger" type="button" data-notes-delete aria-label="{{ __('nina::notes.delete') }}" title="{{ __('nina::notes.delete') }}"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
            </div>
        </div>

    </div>

    <div class="nina-app-foot">{{ __('nina::notes.kept') }}</div>

</div>
