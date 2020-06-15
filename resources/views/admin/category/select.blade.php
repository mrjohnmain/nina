<div class="margin-bottom">

    {!! Form::select('category_id[]', \MrJohnMain\Nina\Models\Category::where($type, true)->orderBy('hierarchical_name', 'asc')->pluck('hierarchical_name', 'id'), ($category ? $category->id : null), ['placeholder' => 'Category', 'class' => 'form-control']) !!}

</div>