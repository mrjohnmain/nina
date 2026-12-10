<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-user').dataTable({
            'autoWidth': false,
            'processing': true,
            'serverSide': true,
            'stateSave': true,
            'columns': [
                { 'data': 'name' },
                { 'data': 'email' },
                { 'data': 'text_level' },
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
                    var icon = $('<button />').attr('href', '/admin/user/' + data).attr('data-method', 'delete').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    if(!full.can_delete) {
                        icon.prop('disabled', true).attr('title', 'This user cannot be deleted');
                    }

                    return icon[0].outerHTML;
                }}
            ],
            'createdRow': function( row, data, index ) {
                if(data.can_edit) {
                    $(row).attr('href', '/admin/user/' + data.id + '/edit').addClass('clickable modal-toggle').attr('title', 'Click to edit');
                }
            }
        });

    });

</script>

<div class="table-responsive">
    <table class="table table-bordered table-user" data-page-length="10" data-ajax="{{ route('admin.user.data') }}">

        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col" class="narrow">Level</th>
                <th scope="col" class="narrow">Active</th>
                <th scope="col" class="narrow" data-orderable="false"></th>
            </tr>
        </thead>

        <tfoot>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Level</th>
                <th>Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>