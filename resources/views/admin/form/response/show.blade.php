<div class="modal-header">
    <h4 class="modal-title" id="generic-label">{{ $title }} - {{ $response->created_at->format('d/m/Y H:i') }}</h4>
    <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
        &lt;&gt;
    </button>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">

    @foreach($form->activeFields as $field)

        <div class="form-group">

            <h4>{{ $field->name }}</h4>

            @if($field->isText())

                {{ $response->valueFor($field) }}

            @elseif($field->isTextarea())

                {!! \MrJohnMain\Nina\Library\Util::parse($response->valueFor($field)) !!}

            @else

                <i class="far fa-{{ $form->active ? 'check-' : '' }}square" title="{{ $form->active ? 'Active' : 'Inactive' }}"></i>

            @endif

        </div>

    @endforeach

    <div class="form-group text-right">

        <strong>IP</strong>
        {{ $response->ip }}

    </div>

</div>
<div class="modal-footer">

    <div class="text-right margin-top">

        <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

    </div>

</div>