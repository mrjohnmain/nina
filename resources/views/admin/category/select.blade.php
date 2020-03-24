<div class="margin-bottom">

    {!! Form::select('category_id[]', \App\Helper\Category::nested(), ($category ? $category->id : null), ['placeholder' => 'Category', 'class' => 'form-control']) !!}

</div>