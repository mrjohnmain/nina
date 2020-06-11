<div class="form-group select-all-container">

     <label>
         <input type="checkbox" class="select-all" name="select_all" /> Select All
     </label>

    @include('nina::admin.category.select.parent', ['categories' => Category::nested(), 'parent' => $parent])

</div>