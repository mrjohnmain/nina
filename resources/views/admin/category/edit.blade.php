{!! Form::open(['route' => ['admin.category.update', $category->id], 'method' => 'put', 'class' => 'category-update ajax-form', 'data-load' => '.category-list']) !!}

    {!! Form::hidden('id', $category->id) !!}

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

            {!! Form::text('name', $category->name, ['placeholder' => 'Name', 'class' => 'form-control reference-source']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('reference', $category->reference, ['placeholder' => 'Reference', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::textarea('content', $category->content, ['placeholder' => 'Content', 'class' => 'form-control', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group">

            {!! Form::select('parent_id', \MrJohnMain\Nina\Models\Category::orderBy('hierarchical_name', 'asc')->pluck('hierarchical_name', 'id'), $category->parent_id, ['placeholder' => 'Parent', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group">

            <div class="float-right">
                <label>
                    {!! Form::hidden('post', 0) !!}
                    {!! Form::checkbox('post', 1, $category->posts, ['title' => 'Posts', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Posts', 'data-off' => 'Posts', 'autocomplete' => 'off']) !!}
                </label>
            </div>

            <label>
                {!! Form::hidden('article', 0) !!}
                {!! Form::checkbox('article', 1, $category->articles, ['title' => 'Articles', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '100', 'data-height' => '20', 'data-on' => 'Articles', 'data-off' => 'Articles', 'autocomplete' => 'off']) !!}
            </label>

        </div>

        <div class="form-group">

            <label>
                {!! Form::hidden('product', 0) !!}
                {!! Form::checkbox('product', 1, $category->products, ['title' => 'Products', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '100', 'data-height' => '20', 'data-on' => 'Products', 'data-off' => 'Products', 'autocomplete' => 'off']) !!}
            </label>

        </div>

        <div class="form-group">

            <div class="float-right">
                <label>
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, $category->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                </label>
            </div>

            <label>
                {!! Form::hidden('registered', 0) !!}
                {!! Form::checkbox('registered', 1, $category->registered, ['class' => 'registered toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'Registered User', 'data-off' => 'Registered User']) !!}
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