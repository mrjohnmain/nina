{!! Form::open(['route' => ['admin.category.store'], 'method' => 'post', 'class' => 'category-update ajax-form', 'data-load' => '.category-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group">

            {!! Form::textarea('content', '', ['placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group">

            {!! Form::select('parent_id', \MrJohnMain\Nina\Models\Category::orderBy('name', 'asc')->pluck('name', 'id'), '', ['placeholder' => 'Parent', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>
    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}