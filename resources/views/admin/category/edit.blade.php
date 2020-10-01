{!! Form::open(['route' => $category->exists ? ['admin.category.update', $category->id] : ['admin.category.store'], 'method' => ($category->exists ? 'put' : 'post'), 'class' => 'category-update ajax-form', 'data-load' => '.category-list']) !!}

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
    <div class="modal-body reference-source-container">

        <div class="form-group">

            <label>Name</label>

            {!! Form::text('name', $category->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($category->exists ? '' : 'reference-source')]) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $category->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($category->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Content</label>

            {!! Form::textarea('content', $category->content, ['placeholder' => 'Content', 'class' => 'form-control ' . ($category->exists ? '' : 'reference-generate'), 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group">

            <label>Parent</label>

            {!! Form::select('parent_id', \MrJohnMain\Nina\Models\Category::orderBy('hierarchical_name', 'asc')->pluck('hierarchical_name', 'id'), $category->parent_id, ['placeholder' => 'Parent', 'class' => 'form-control']) !!}

        </div>

        <div class="row">

            <div class="form-group col-sm-4">

                <label>
                    {!! Form::hidden('post', 0) !!}
                    {!! Form::checkbox('post', 1, $category->post, ['title' => 'Posts', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Posts', 'data-off' => 'Posts', 'autocomplete' => 'off']) !!}
                </label>

            </div>

            <div class="form-group col-sm-4 center">

                <label>
                    {!! Form::hidden('article', 0) !!}
                    {!! Form::checkbox('article', 1, $category->article, ['title' => 'Articles', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '100', 'data-height' => '20', 'data-on' => 'Articles', 'data-off' => 'Articles', 'autocomplete' => 'off']) !!}
                </label>

            </div>

            <div class="form-group col-sm-4 right">

                <label>
                    {!! Form::hidden('product', 0) !!}
                    {!! Form::checkbox('product', 1, $category->product, ['title' => 'Products', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '100', 'data-height' => '20', 'data-on' => 'Products', 'data-off' => 'Products', 'autocomplete' => 'off']) !!}
                </label>

            </div>

        </div>

        <div class="row">

            <div class="form-group col-sm-6">

                <label>
                    {!! Form::hidden('registered', 0) !!}
                    {!! Form::checkbox('registered', 1, $category->registered, ['class' => 'registered toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'Registered User', 'data-off' => 'Registered User']) !!}
                </label>

            </div>

            <div class="form-group col-sm-6 right">

                <label>
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, $category->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                </label>

            </div>

        </div>

        @if($category->exists)

            <div class="form-text text-muted text-right">
                Last updated on {{ $category->updated_at->format('d/m/Y') }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-right">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($category->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}