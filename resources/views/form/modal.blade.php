{{-- A form inside one of nina::common.modal's modals, opened by a link with class modal-toggle --}}
<div class="modal-header">
    <h2 class="modal-title h4" id="generic-label">{{ $form->name }}</h2>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    {!! \MrJohnMain\Nina\Library\Widget::render('form', $form->id) !!}
</div>
