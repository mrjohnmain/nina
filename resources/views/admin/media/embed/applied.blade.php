<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-media').dataTable({
            'autoWidth': false,
            'processing': true,
            'pageLength': 50,
            'dom': 'p',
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
                    var icon = $('<button />').attr('href', '/admin/{{ $record->type }}/media/' + data).attr('data-method', 'delete').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    return icon[0].outerHTML;
                }}
            ],
            'preDrawCallback': function() {
                $('.table-media-grid').empty();
            },
            'rowCallback': function( row, data ) {

                var thumbnail_element = $('<img />').attr('src', data.thumbnail).attr('alt', data.name + ' Thumbnail').addClass('product-thumbnail').addClass(data.name);

                var name_element = $('<h4 />').addClass('media-name media-name-' + data.id).append(data.name);

                var select_element = $('<button />').attr('title', 'Featured').data('id', data.id).addClass('btn btn-xs btn-secondary media-featured-select').append($('<i />').addClass('fa fa-check-square')).append($('<i />').addClass('fa fa-square'));

                var featured_media_id = {{ $record->featuredMedia() ? $record->featuredMedia()->id : 'false' }};

                if(data.id == featured_media_id) {
                    select_element.addClass('selected');
                }

                var button_element = $('<div />').addClass('button-container').append(select_element);

                var thumbnail = $('<div />').addClass('media-thumbnail');

                var container = $('<div />').addClass('media-thumbnail-container');

                thumbnail.append(button_element).append(thumbnail_element).append(name_element);

                container.append(thumbnail);

                $('.table-media-grid').append(container);
            }
        });

         $('.table-media').hide();

    });

</script>

{!! Form::hidden('featured_media_id', ($record->featuredMedia() ? $record->featuredMedia()->id : false), ['class' => 'featured_media_id']) !!}

<div class="form-group media-container">

    <div class="mb-1 clear">

        <div class="float-end">

            {!! link_to_route('admin.' . $record->type . '.media.index', 'Add / Edit Media', [$record->identifier], ['class' => 'btn btn-sm btn-secondary modal-toggle', 'data-wide' => 'true', 'data-full-width' => 'true', 'data-sub-modal' => 'true', 'title' => 'Add / edit media']) !!}

        </div>

        <h4>Media</h4>

    </div>

    <div class="table-responsive hidden-container">

        <table class="table table-bordered table-media" data-page-length="10" data-ajax="{{ route('admin.' . $record->type . '.media.data', [$record->identifier]) }}">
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


<div class="help-block">Select a media item to set is as the featured media for this record</div>