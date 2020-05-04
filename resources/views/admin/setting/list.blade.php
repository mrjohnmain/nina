<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Key</th>
                <th>Type</th>
                <th>Value</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Key</th>
                <th>Type</th>
                <th>Value</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($settings as $setting)

                <tr href="{!! route('admin.setting.edit', $setting->id) !!}" class="modal-toggle" data-toggle="modal" data-target="#remote-modal" title="Click to edit setting">
                    <td>{{ $setting->key }}</td>
                    <td>{{ $setting->type }}</td>
                    <td>{{ $setting->value }}</td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>