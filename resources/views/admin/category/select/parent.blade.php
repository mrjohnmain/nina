<ul class="list-nested">

    @foreach($categories as $category)

        <li>
            <label>

                {!! Form::checkbox('category_id[]', $category->id, ($parent && $parent->hasCategory($category)), ['title' => $category->name, 'class' => 'category-select', 'data-bs-parent-reference' => $category->parents->pluck('id')->implode('-'), 'id' => 'category-' . $category->id]) !!}
                {{ $category->name }}

            </label>  

            @include('nina::admin.category.select.parent', ['categories' => $category->nested, 'parent' => $parent])

        </li>

    @endforeach

</ul>