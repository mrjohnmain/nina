{!! Form::open(['route' => $faq->exists ? ['admin.faq.update', $faq->id] : ['admin.faq.store'], 'method' => ($faq->exists ? 'put' : 'post'), 'class' => 'faq-update ajax-form']) !!}

    {!! Form::hidden('id', $faq->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            <label>Title</label>

            {!! Form::text('name', $faq->name, ['placeholder' => 'Title', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Content</label>

            {!! Form::textarea('content', $faq->content, ['placeholder' => 'Content', 'class' => 'form-control', 'rows' => 6, 'cols' => null]) !!}

        </div>

        <div class="form-group right">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $faq->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        @if($faq->exists)

            <div class="form-text text-muted text-right">
                Last updated on {{ $faq->updated_at->format('d/m/Y') }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-right">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($faq->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}