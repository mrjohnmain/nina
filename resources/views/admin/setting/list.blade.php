{? $settings = \MrJohnMain\Nina\Models\Setting::all() ?}

<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th scope="col">Key</th>
                <th scope="col">Type</th>
                <th scope="col">Value</th>
                <th scope="col" class="narrow" data-orderable="false"></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Key</th>
                <th>Type</th>
                <th>Value</th>
                <th></th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($settings as $setting)

                <tr href="{!! route('admin.setting.edit', $setting->id) !!}" class="modal-toggle" title="Click to edit setting">
                    <td>{{ $setting->key }}</td>
                    <td>{{ $setting->type }}</td>
                    <td>

                        @switch($setting->type)

                            @case('checkbox')

                                <i class="far fa{{ $setting->value ? '-check' : '' }}-square"></i>

                                @break

                            @case('text')
                            @case('textarea')
                            @default
                        
                                {{ $setting->value }}

                        @endswitch

                    </td>
                    <td>
                        <a href="{{ route('admin.setting.destroy', [$setting->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Setting" data-type="setting" data-load=".setting-list">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>