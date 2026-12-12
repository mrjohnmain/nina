<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-url').dataTable({
            'autoWidth': false,
            'processing': true,
            'serverSide': true,
            'stateSave': true,
            'columns': [
                { 'data': 'code' },
                { 'data': 'full_url', 'sortable': false, 'searchable': false },
                { 'data': 'url' },
                { 'data': 'logs_count', 'searchable': false },
                { 'data': 'id', 'sortable': false, 'render': function(data, type, full) {
                    var icon = $('<button />').attr('href', '/admin/url/' + data).attr('data-method', 'delete').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    if(!full.can_delete) {
                        icon.prop('disabled', true).attr('title', 'This short link cannot be deleted');
                    }

                    return icon[0].outerHTML;
                }}
            ],
            'createdRow': function( row, data, index ) {
                if(data.can_edit) {
                    $(row).attr('href', '/admin/url/' + data.id + '/edit').addClass('clickable modal-toggle').attr('title', 'Click to edit');
                }
            }
        });

    });

</script>

<div class="table-responsive">
    <table class="table table-bordered table-url" data-page-length="10" data-ajax="{{ route('admin.url.data') }}">
        <thead>
            <tr>
                <th scope="col">Code</th>
                <th scope="col">Short link</th>
                <th scope="col">Goes to</th>
                <th scope="col" class="narrow">Visits</th>
                <th scope="col" class="narrow" data-orderable="false"></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Code</th>
                <th>Short link</th>
                <th>Goes to</th>
                <th>Visits</th>
                <th></th>
            </tr>
        </tfoot>
        <tbody>

        </tbody>
    </table>
</div>
