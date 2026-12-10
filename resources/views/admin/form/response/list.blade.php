<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">

    document.addEventListener('DOMContentLoaded', function() {

        $('.table-response-{{ $form->id }}').dataTable({
            'autoWidth': false,
            'processing': true,
            'serverSide': true,
            'stateSave': true,
            'columns': [
                {
                    'data': 'created_at',
                    'render': function(data, type, full) {
                        if (type == 'display')  {
                            return dayjs(data).format('DD/MM/YYYY HH:mm');
                        }

                        return data;
                    }
                },
                { 'data': 'first_field' },
                { 'data': 'ip' },
                {
                    'data': 'blacklist',
                    'type': 'icon',
                    'render': function(data, type, full) {
                        if(type == 'display') {
                            return data ? $('<div/>').addClass('text-center').append($('<i/>').addClass('far fa-check-square'))[0].outerHTML : $('<div/>').addClass('text-center').append($('<i/>').addClass('far fa-square'))[0].outerHTML;
                        }

                        return data ? '1' : '';
                    }
                },
                { 'data': 'id', 'sortable': false, 'render': function(data, type, full) {

                    var release_icon = $('<button />').attr('href', '/admin/form/{{ $form->id }}/response/' + data + '/release').attr('title', 'Release This Response').addClass('btn btn-xs btn-secondary ajax-link').attr('data-confirmation', 'Are you sure you wish to release this response?').attr('data-table-reload', true).append($('<i />').addClass('fa fa-sign-out-alt'));

                    var resend_icon = $('<button />').attr('href', '/admin/form/{{ $form->id }}/response/' + data + '/resend').attr('title', 'Resend This Response').addClass('btn btn-xs btn-secondary ajax-link').attr('data-confirmation', 'Are you sure you wish to resend this response?').append($('<i />').addClass('fa fa-sync'));

                    var delete_icon = $('<button />').attr('href', '/admin/form/{{ $form->id }}/response/' + data).attr('data-method', 'delete').attr('title', 'Delete This Response').data('type', 'response').addClass('btn btn-xs btn-danger delete').append($('<i />').addClass('fa fa-trash'));

                    var icons = $('<span />').addClass('nobr');

                    if(full.blacklist) {
                        icons.append(release_icon).append('&nbsp;');
                    }

                    icons.append(resend_icon).append('&nbsp;').append(delete_icon);

                    return icons[0].outerHTML;
                }}
            ],
            'createdRow': function( row, data, index ) {
                $(row).attr('href', '/admin/form/{{ $form->id }}/response/' + data.id).addClass('modal-toggle record-container').attr('title', 'Click to view response');
            }
        });

    });

</script>

<div class="table-responsive">
    <table class="table table-bordered table-response table-response-{{ $form->id }}" data-order='[[0, "desc"]]' data-page-length="10" data-ajax="{{ route('admin.form.response.data', [$form->id, 'blacklist' => ($blacklist ?? false)]) }}">

        <thead>
            <tr>
                <th scope="col">Date</th>

                @if($field = $form->activeFields()->first())

                    <th scope="col">{{ $field->name }}</th>

                @else

                    <th scope="col"></th>

                @endif

                <th scope="col">IP</th>
                <th scope="col" class="narrow">Blacklist</th>
                <th scope="col" class="narrow"></th>
            </tr>
        </thead>

        <tfoot>
            <tr>
                <th>Date</th>

                @if($field = $form->activeFields()->first())

                    <th>{{ $field->name }}</th>

                @else

                    <th></th>

                @endif

                <th>IP</th>
                <th class="narrow">Blacklist</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>