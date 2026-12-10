<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-products').dataTable({
            'autoWidth': false,
            'processing': true,
            'stateSave': true,
            'columns': [
                {
                    'data': 'thumbnail',
                    'render': function(data, type, full) {
                        if (type == 'display')  {
                            return $('<img />').attr('src', data).attr('alt', full.name + ' Thumbnail').addClass('product-thumbnail').addClass(full.name)[0].outerHTML;
                        }

                        return full.name;
                    }
                },
                { 'data': 'name' },
                {
                    'data': 'categories',
                    'render':  function(data, type, full) {
                        if (type == 'display')  {
                            return data.join('<br />');
                        }

                        return data.length ? data[0] : '';
                    }
                },
                {
                    'data': 'featured',
                    'type': 'icon',
                    'render': function(data, type, full) {
                        if(type == 'display') {
                            return data ? $('<div/>').addClass('text-center').append($('<i/>').addClass('far fa-check-square'))[0].outerHTML : $('<div/>').addClass('text-center').append($('<i/>').addClass('far fa-square'))[0].outerHTML;
                        }

                        return data ? '1' : '';
                    }
                },
                {
                    'data': 'active',
                    'type': 'icon',
                    'render': function(data, type, full) {
                        if(type == 'display') {
                            return data ? $('<div/>').addClass('text-center').append($('<i/>').addClass('far fa-check-square'))[0].outerHTML : $('<div/>').addClass('text-center').append($('<i/>').addClass('far fa-square'))[0].outerHTML;
                        }

                        return data ? '1' : '';
                    }
                },
                { 'data': 'id', 'sortable': false, 'render': function(data, type, full) {
                    var icon = $('<button />').attr('href', '/admin/product/' + data).attr('data-method', 'delete').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    if(!full.can_delete) {
                        icon.prop('disabled', true).attr('title', 'This product cannot be deleted');
                    }

                    return icon[0].outerHTML;
                }}
            ],
            'createdRow': function( row, data, index ) {
                if(data.can_edit) {
                    $(row).data('wide', 'true').attr('href', '/admin/product/' + data.id + '/edit').addClass('clickable modal-toggle').attr('title', 'Click to edit');
                }
            }
        });

    });

</script>

<div class="table-responsive">
    <table class="table table-bordered table-products" data-page-length="10" data-ajax="{{ route('admin.product.data') }}">
        <thead>
            <tr>
                <th scope="col" class="narrow"></th>
                <th scope="col">Name</th>
                <th scope="col">Category</th>
                <th scope="col" class="narrow">Featured</th>
                <th scope="col" class="narrow">Active</th>
                <th scope="col" class="narrow" data-orderable="false"></th>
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

        </tbody>
    </table>
</div>