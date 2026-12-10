<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-faq').dataTable({
            'autoWidth': false,
            'processing': true,
            'serverSide': true,
            'columns': [
                { 'data': 'sequence', 'visible': false },
                { 'data': 'name', 'sortable': false },
                {
                    'data': 'active',
                    'type': 'icon',
                    'sortable': false,
                    'render': function(data, type, full) {
                        if(type == 'display') {
                            return data ? $('<div/>').addClass('text-center').append($('<i/>').addClass('far fa-check-square'))[0].outerHTML : $('<div/>').addClass('text-center').append($('<i/>').addClass('far fa-square'))[0].outerHTML;
                        }

                        return data ? '1' : '';
                    }
                },
                { 'data': 'id', 'sortable': false, 'render': function(data, type, full) {
                    var icon = $('<button />').attr('href', '/admin/faq/' + data).attr('data-method', 'delete').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    if(!full.can_delete) {
                        icon.prop('disabled', true).attr('title', 'This FAQ cannot be deleted');
                    }

                    return icon[0].outerHTML;
                }}
            ],
            'createdRow': function( row, data, index ) {
                $(row).addClass('sortable-element').attr('id', 'faq_id_' + data.id);

                if(data.can_edit) {
                    $(row).attr('href', '/admin/faq/' + data.id + '/edit').addClass('clickable modal-toggle').attr('title', 'Click to edit');
                }
            }
        });

    });

</script>

<div class="table-responsive">
    <table class="table table-bordered table-faq" data-page-length="10" data-ajax="{{ route('admin.faq.data') }}">
        <thead>
            <tr>
                <th scope="col"></th>
                <th scope="col">Name</th>
                <th scope="col" class="narrow">Active</th>
                <th scope="col" class="narrow" data-orderable="false"></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th></th>
                <th>Name</th>
                <th>Active</th>
                <th></th>
            </tr>
        </tfoot>
        <tbody class="sortable" data-url="{{ route('admin.faq.sort') }}">

        </tbody>
    </table>
</div>