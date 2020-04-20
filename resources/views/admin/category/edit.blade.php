{!! Form::open(['route' => ['admin.category.update', $category->id], 'method' => 'put', 'class' => 'category-update ajax-form', 'data-load' => '.category-list']) !!}

    {!! Form::hidden('id', $category->id) !!

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', $category->name, ['placeholder' => 'Name', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group">

            {!! Form::textarea('content', $category->content, ['placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group">

            {!! Form::select('parent_id', \MrJohnMain\Nina\Models\Category::orderBy('name', 'asc')->pluck('name', 'id'), $category->parent_id, ['placeholder' => 'Parent', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $category->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        <div class="form-text text-muted text-right">
            Last updated on {{ $category->updated_at->format('d/m/Y') }}
        </div>
    </div>
    <div class="modal-footer">

        <div class="text-right">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Update', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}