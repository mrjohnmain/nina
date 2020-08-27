
@if($products->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table" data-page-length="10">
            <thead>
                <tr>
                    <th class="narrow"></th>
                    <th>Name</th>
                    <th>Category</th>
                    <th class="narrow">Featured</th>
                    <th class="narrow">Active</th>
                    <th class="narrow" data-orderable="false"></th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th></th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th></th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($products as $product)

                    <tr href="{!! route('admin.product.edit', $product->id) !!}" class="modal-toggle" data-toggle="modal" data-target="#remote-modal-wide" title="Click to edit product">
                        <td data-order="{{ $product->name }}">
                            {!! Html::image(route('product.thumbnail', $product->id), $product->name . ' Thumbnail', ['class' => 'product-thumbnail']) !!}
                        </td>

                        <td>{{ $product->name }}</td>
                        <td>{!! $product->categories->pluck('hierarchical_name')->implode('<br />') !!}</td>
                        <td data-order="{{ $product->featured ? 1 : '' }}"><i class="far fa-{{ $product->featured ? 'check-' : '' }}square" title="{{ $product->active ? 'Featured' : 'Not Featured' }}"></i>
                        </td>
                        <td data-order="{{ $product->active ? 1 : '' }}"><i class="far fa-{{ $product->active ? 'check-' : '' }}square" title="{{ $product->active ? 'Active' : 'Inactive' }}"></i>
                        </td>
                        <td>
                            <a href="{{ route('admin.product.destroy', [$product->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Product" data-type="product" data-load=".product-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no products in the system</div>

@endif