@if(Product::count())

    <li class="nav-item dropdown">
        <a class="nav-link" href="{{ route('product.index') }}" title="Products">Products</a>

        @if($product_categories = Category::product())

            <ul class="ml-auto">

                @foreach($product_categories as $level_one_category)

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('product.category.index', $level_one_category->path) }}" title="{{ $level_one_category->name }}">{{ $level_one_category->name }}</a>

                        @if($level_one_category->productChildren()->count())

                            <ul class="ml-auto">

                                @foreach($level_one_category->productChildren as $level_two_category)

                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('product.category.index', $level_two_category->path) }}" title="{{ $level_two_category->name }}">{{ $level_two_category->name }}</a>
                                    </li>

                                @endforeach

                            </ul>

                        @endif

                    </li>

                @endforeach

            </ul>

        @endif

    </li>

@endif