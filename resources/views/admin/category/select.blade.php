<div class="margin-bottom">

    {!! Form::select('category_id[]', Category::nested($type), ($category ? $category->id : null), ['placeholder' => 'Category', 'class' => 'form-control']) !!}

</div>