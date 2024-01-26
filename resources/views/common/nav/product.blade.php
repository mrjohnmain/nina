@if(Product::visible()->count())

    <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="Product-dropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Products">Products</a>

        @include('nina::common.nav.category.parent', ['categories' => Category::productVisibleNested(), 'type' => 'product'])

    </li>

@endif