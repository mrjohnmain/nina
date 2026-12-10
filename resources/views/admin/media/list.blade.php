<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-media').dataTable({
            'autoWidth': false,
            'processing': true,
            'serverSide': true,
            'dom': 'p',
            'lengthMenu': [10, 25, 50, 100],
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
                    var icon = $('<button />').attr('href', '/admin/media/' + data).attr('data-method', 'delete').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    if(!full.can_delete) {
                        icon.prop('disabled', true).attr('title', 'This media cannot be deleted');
                    }

                    return icon[0].outerHTML;
                }}
            ],
            'preDrawCallback': function() {
                $('.table-media-grid').empty();
            },
            'rowCallback': function( row, data ) {

                var thumbnail_element = $('<img />').attr('src', data.thumbnail).attr('alt', data.name + ' Thumbnail').addClass('product-thumbnail').addClass(data.name);

                var name_element = $('<h4 />').append(data.name);

                var active_element = data.active ? $('<span/>').addClass('btn btn-xs btn-primary mr-1').attr('title', 'Active').append($('<i/>').addClass('far fa-check-square')) : $('<div/>').addClass('float-start').attr('title', 'Inactive').append($('<i/>').addClass('fa fa-square'));

                var delete_element = $('<button />').attr('title', 'Delete').attr('href', '/admin/media/' + data.id).attr('data-method', 'delete').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                if(!data.can_delete) {
                    delete_element.prop('disabled', true).attr('title', 'This media cannot be deleted');
                }

                var button_element = $('<div />').addClass('button-container text-end').append(active_element).append(delete_element);

                var thumbnail = $('<div />').addClass('media-thumbnail');

                var container = $('<div />').addClass('media-thumbnail-container');

                if(data.can_edit) {
                    container.data('wide', 'true').attr('href', '/admin/media/' + data.id + '/edit').addClass('clickable modal-toggle').attr('title', 'Click to edit');
                }

                thumbnail.append(button_element).append(thumbnail_element).append(name_element);

                container.append(thumbnail);

                $('.table-media-grid').append(container);

            }
        });

         $('.table-media').hide();

    });

</script>

<div class="media-container">

    <div class="table-responsive hidden-container">
        <table class="table table-bordered table-media" data-page-length="25" data-ajax="{{ route('admin.media.data') }}">
            <thead>
                <tr>
                    <th scope="col" class="narrow"></th>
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
            <tbody>

            </tbody>
        </table>
    </div>

    <div class="table-media-grid grid">
    </div>

</div>