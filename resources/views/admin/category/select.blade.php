<div class="margin-bottom">

    {!! Form::select('category_id[]', \MrJohnMain\Nina\Helpers\Category::nested(), ($category ? $category->id : null), ['placeholder' => 'Category', 'class' => 'form-control']) !!}

</div>