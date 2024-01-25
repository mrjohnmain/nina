<div class="modal-header">
    <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">

    @if($form->responses()->count())

        <div class="response-list" data-url="{{ route('admin.form.response.list', $form->id) }}">

            @include('nina::admin.form.response.list')

        </div>

    @else

        <div class="form-text text-muted">

            There are no responses

        </div>

    @endif

</div>
<div class="modal-footer">

    <div class="text-end mt-3">

        <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

    </div>

</div>