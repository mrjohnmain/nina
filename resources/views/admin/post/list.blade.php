<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-posts').dataTable({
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
                            return dayjs(data).format('DD/MM/YYYY HH:mm');
                        }

                        return data;
                    }
                },
                {
                    'data': 'published_at',
                    'render': function(data, type, full) {
                        if(!data)
                            return '';

                        if (type == 'display')  {
                            return dayjs(data).format('DD/MM/YYYY HH:mm');
                        }

                        return data;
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
                    var delete_icon = $('<button />').attr('href', '/admin/post/' + data).attr('data-method', 'delete').attr('title', 'Delete this post').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    if(!full.can_delete) {
                        delete_icon.prop('disabled', true).attr('title', 'This post cannot be deleted');
                    }

                    var edit_icon = $('<a />').attr('data-wide', 'true').attr('href', '/admin/post/' + data + '/edit').addClass('modal-toggle').attr('title', 'Quick editor').addClass('btn btn-xs btn-secondary').append($('<i />').addClass('fa fa-pencil-alt'));

                    var icons = $('<span />').addClass('nobr').append(delete_icon).append('&nbsp;').append(edit_icon);

                    return icons[0].outerHTML;
                }}
            ],
            'createdRow': function( row, data, index ) {
                if(data.can_edit) {
                    $(row).attr('href', '/admin/post/' + data.id + '/edit').addClass('navigate').attr('title', 'Click to edit');
                }
            }
        });

    });

</script>

<div class="table-responsive">
    <table class="table table-bordered table-posts" data-page-length="10" data-ajax="{{ route('admin.post.data') }}">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Reference</th>
                <th scope="col">Edited</th>
                <th scope="col">Published</th>
                <th scope="col" class="narrow">Active</th>
                <th scope="col" class="narrow" data-orderable="false"></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th>Published</th>
                <th>Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
        <tbody>

        </tbody>
    </table>
</div>