{? $product_option_types = \MrJohnMain\Nina\Models\ProductOptionType::all() ?}

<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Reference</th>
                <th scope="col" class="narrow">Highlight</th>
                <th scope="col" class="narrow">Active</th>
                <th scope="col" class="narrow" data-orderable="false"></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Name</th>
                <th>Reference</th>
                <th>Highlight</th>
                <th>Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($product_option_types as $product_option_type)

                <tr href="{{ route('admin.product-option-type.edit', [$product_option_type->id]) }}" title="Click to view option type" class="modal-toggle record-container" data-wide="true">
                    <td>{{ $product_option_type->name }}</td>
                    <td>{{ $product_option_type->reference }}</td>
                    <td class="center" data-order="{{ $product_option_type->highlight ? 1 : '' }}"><i class="far fa-{{ $product_option_type->highlight ? 'check-' : '' }}square" title="{{ $product_option_type->highlight ? 'Highlighted' : 'Not Highlighted' }}"></i></td>
                    <td class="center" data-order="{{ $product_option_type->active ? 1 : '' }}"><i class="far fa-{{ $product_option_type->active ? 'check-' : '' }}square" title="{{ $product_option_type->active ? 'Active' : 'Inactive' }}"></i></td>
                    <td>
                        <a href="{{ route('admin.product-option-type.destroy', [$product_option_type->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Option Type" data-type="post" data-load=".product-option-type-list">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>