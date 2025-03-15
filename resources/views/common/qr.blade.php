
<div class="modal-header">
    <h4 class="modal-title">QR Code</h4>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>

<div class="modal-body">

    <div class="center">

        <h3>{{ $url }}</h3>

        <div class="mt-2">

            {!! Html::image(route('admin.qr.simple'), 'QR Code', ['class' => '']) !!}

        </div>

    </div>

</div>