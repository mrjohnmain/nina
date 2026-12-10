<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-media-list').dataTable({
            'autoWidth': false,
            'processing': true,
            'serverSide': true,
            'dom': 'pf',
            'lengthMenu': [],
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
                $('.table-media-list-grid').empty();
            },
            'rowCallback': function( row, data ) {

                var thumbnail_element = $('<img />').attr('src', data.thumbnail).attr('alt', data.name + ' Thumbnail').addClass('product-thumbnail').addClass(data.name);

                var name_element = $('<h4 />').addClass('media-name media-name-' + data.id).append(data.name);

                var select_element = $('<button />').attr('title', 'Select').data('id', data.id).addClass('btn btn-xs btn-secondary media-thumbnail-select').append($('<i />').addClass('fa fa-check-square')).append($('<i />').addClass('fa fa-square'));

                if(data.selected) {
                    select_element.addClass('selected');

                    var input = $('<input />').attr('type', 'hidden').attr('name', 'media_id[]').addClass('media-id-' + data.id).val(data.id);
                    $('.media-embed').append(input);
                }

                var button_element = $('<div />').addClass('button-container').append(select_element);

                var thumbnail = $('<div />').addClass('media-thumbnail').attr('href', '/admin/{{ $record->type }}/{{ $record->identifier }}/media/' + data.id);

                var container = $('<div />').addClass('media-thumbnail-container');

                thumbnail.append(button_element).append(thumbnail_element).append(name_element);

                container.append(thumbnail);

                $('.table-media-list-grid').append(container);
            },
            'drawCallback': function(settings) {

                $('.table-media-list-grid .media-thumbnail:first').click();

            }
        });

        $('.table-media-list').hide();

    });

</script>

<div class="row">

    <div class="col-lg-9">

        <div class="form-group media-container">

            <div class="table-responsive hidden-container">

                <table class="table table-bordered table-media-list" data-page-length="50" data-ajax="{{ route('admin.' . $record->type . '.media.list', [$record->identifier]) }}">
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

            <div class="table-media-list-grid grid">
            </div>

        </div>

    </div>

    <div class="col-lg-3 media-detail">

    </div>

</div>