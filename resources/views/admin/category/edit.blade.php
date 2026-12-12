{!! Form::open(['route' => $category->exists ? ['admin.category.update', $category->id] : ['admin.category.store'], 'method' => ($category->exists ? 'put' : 'post'), 'class' => 'category-update ajax-form']) !!}

    {!! Form::hidden('id', $category->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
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

            {!! Form::textarea('content', $category->content, ['placeholder' => 'Content', 'class' => 'form-control', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group">

            <label>Parent</label>

            {!! Form::select('parent_id', \MrJohnMain\Nina\Models\Category::orderBy('hierarchical_name', 'asc')->pluck('hierarchical_name', 'id'), $category->parent_id, ['placeholder' => 'Parent', 'class' => 'form-control']) !!}

        </div>

        <div class="row mt-2">

            <div class="form-group col-sm-4">

                <div class="form-check form-switch">
                    {!! Form::hidden('post', 0) !!}
                    {!! Form::checkbox('post', 1, $category->post, ['class' => 'form-check-input', 'title' => 'Posts', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Posts']) !!}
<label class="form-check-label ms-2">Posts</label>
                </div>

            </div>

            <div class="form-group col-sm-4 center">

                <div class="form-check form-switch">
                    {!! Form::hidden('article', 0) !!}
                    {!! Form::checkbox('article', 1, $category->article, ['class' => 'form-check-input', 'title' => 'Articles', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Articles']) !!}
<label class="form-check-label ms-2">Articles</label>
                </div>

            </div>

            <div class="form-group col-sm-4 right">

                <div class="form-check form-switch">
                    {!! Form::hidden('product', 0) !!}
                    {!! Form::checkbox('product', 1, $category->product, ['class' => 'form-check-input', 'title' => 'Products', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Products']) !!}
<label class="form-check-label ms-2">Products</label>
                </div>

            </div>

        </div>

        <div class="row">

            <div class="form-group col-sm-6">

                <div class="form-check form-switch">
                    {!! Form::hidden('registered', 0) !!}
                    {!! Form::checkbox('registered', 1, $category->registered, ['class' => 'form-check-input registered toggle-switch', 'role' => 'switch', 'aria-label' => 'Registered User']) !!}
<label class="form-check-label ms-2">Registered User</label>
                </div>

            </div>

            <div class="form-group col-sm-6 right">

                <div class="form-check form-switch">
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, $category->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
                </div>

            </div>

        </div>

        @if($category->exists)

            <div class="form-text text-muted text-end">
                Last updated on {{ $category->updated_at_date_formatted }}
            </div>

        @endif


        @include('nina::common.parameter', ['record' => $category])

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($category->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}