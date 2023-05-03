<script>

    $().ready(function() {

        $('.table-pages').dataTable({
            'autoWidth': false,
            'processing': true,
            'serverSide': true,
            'stateSave': true,
            'columns': [
                { 'data': 'name' },
                { 'data': 'reference' },
                {
                    'data': 'updated_at',
                    'render': function(data, type, full) {
                        if (type == 'display')  {
                            return moment(data).format('DD/MM/YYYY HH:mm');
                        }

                        return data;
                    }
                },
                {
                    'data': 'registered',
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
                    var delete_icon = $('<button />').attr('href', '/admin/page/' + data).attr('data-method', 'delete').attr('title', 'Delete this page').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    if(!delete_icon.can_delete) {
                        delete_icon.prop('disabled', true).attr('title', 'This page cannot be deleted');
                    }

                    var edit_icon = $('<a />').attr('data-wide', 'true').attr('data-toggle', 'modal').attr('href', '/admin/page/' + data + '/edit').addClass('modal-toggle').attr('title', 'Quick editor').addClass('btn btn-xs btn-secondary').append($('<i />').addClass('fa fa-pencil-alt'));

                    var icons = $('<span />').addClass('nobr').append(delete_icon).append('&nbsp;').append(edit_icon);

                    return icons[0].outerHTML;
                }}
            ],
            'createdRow': function( row, data, index ) {
                if(data.can_edit) {
                    $(row).attr('href', '/admin/page/' + data.id + '/edit').addClass('navigate').attr('title', 'Click to edit');
                }
            }
        });

    });

</script>

<div class="table-responsive">
    <table class="table table-bordered table-pages" data-page-length="10" data-ajax="{{ route('admin.page.data') }}">
        <thead>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th class="narrow">Registered</th>
                <th class="narrow">Active</th>
                <th class="narrow" data-orderable="false"></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th>Registered</th>
                <th>Active</th>
                <th></th>
            </tr>
        </tfoot>
        <tbody>

        </tbody>
    </table>
</div>