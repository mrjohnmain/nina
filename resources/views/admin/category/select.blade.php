<div class="margin-bottom category-select-container input-group mb-3">

    {!! Form::select('category_id[]', \MrJohnMain\Nina\Models\Category::where($type, true)->orderBy('hierarchical_name', 'asc')->pluck('hierarchical_name', 'id'), ($category ? $category->id : null), ['placeholder' => 'Select...', 'class' => 'form-control custom-select']) !!}

    <div class="input-group-append">
        <button class="input-group-text category-delete btn btn-outline-secondary bg-danger text-white" type="button" title="Remove this category"><i class="fa fa-trash"></i></button>
    </div>

</div>