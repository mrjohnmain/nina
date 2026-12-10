<div class="modal-header">
    <h4 class="modal-title" id="generic-label">{{ $title }} - {{ $response->created_at->format('d/m/Y H:i') }}</h4>
    <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
        &lt;&gt;
    </button>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">

    @if($response->blacklist)

        <div class="danger-block">This response was blacklisted due to the match of <strong>{{ $response->blacklist_match }}</strong></div>

    @endif

    @foreach($form->activeFields as $field)

        <div class="form-group">

            <h4>{{ $field->name }}</h4>

            @if($field->isText())

                {{ $response->valueFor($field) }}

            @elseif($field->isTextarea())

                {!! \MrJohnMain\Nina\Library\Util::parsePlainText($response->valueFor($field)) !!}

            @else

                <i class="far fa-{{ $form->active ? 'check-' : '' }}square" title="{{ $form->active ? 'Active' : 'Inactive' }}"></i>

            @endif

        </div>

    @endforeach

    <div class="form-group text-end">

        <strong>IP</strong>
        {{ $response->ip }}

    </div>

</div>
<div class="modal-footer">

    <div class="text-end mt-3">

        @if($response->blacklist)

            <button type="button" href="{{ route('admin.form.response.release', [$form->id, $response->id]) }}" title="Release This Response" class="btn btn-md btn-secondary ajax-link" data-confirmation="Are you sure you wish to release this response?" data-table-reload="true">
                <i class="fa fa-sign-out-alt"></i>
            </button>

        @endif

        <button type="button" href="{{ route('admin.form.response.resend', [$form->id, $response->id]) }}" title="Resend This Response" class="btn btn-md btn-secondary ajax-link" data-confirmation="Are you sure you wish to resend this response?">
            <i class="fa fa-sync"></i>
        </button>

        <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

    </div>

</div>