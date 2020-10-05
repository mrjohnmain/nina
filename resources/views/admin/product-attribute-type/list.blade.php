{? $product_attribute_types = \MrJohnMain\Nina\Models\ProductAttributeType::all() ?}

<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Reference</th>
                <th class="narrow">Highlight</th>
                <th class="narrow">Active</th>
                <th class="narrow" data-orderable="false"></th>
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

            @foreach($product_attribute_types as $product_attribute_type)

                <tr href="{{ route('admin.product-attribute-type.edit', [$product_attribute_type->id]) }}" title="Click to view attribute type" class="modal-toggle record-container" data-toggle="modal" data-target="#remote-modal-wide">
                    <td>{{ $product_attribute_type->name }}</td>
                    <td>{{ $product_attribute_type->reference }}</td>
                    <td class="center" data-order="{{ $product_attribute_type->highlight ? 1 : '' }}"><i class="far fa-{{ $product_attribute_type->highlight ? 'check-' : '' }}square" title="{{ $product_attribute_type->highlight ? 'Highlighted' : 'Not Highlighted' }}"></i></td>
                    <td class="center" data-order="{{ $product_attribute_type->active ? 1 : '' }}"><i class="far fa-{{ $product_attribute_type->active ? 'check-' : '' }}square" title="{{ $product_attribute_type->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                    <td>
                        <a href="{{ route('admin.product-attribute-type.destroy', [$product_attribute_type->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Attribute Type" data-type="post" data-load=".product-attribute-type-list">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>