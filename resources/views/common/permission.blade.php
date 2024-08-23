@if($config = \MrJohnMain\Nina\Library\Permission::load())

    @if(!empty($config->permissions))

        <hr />

        @foreach($config->permissions as $field => $name)

            <div class="form-group">
                {!! Form::hidden('permissions[' . $field . ']', false) !!}
                {!! Form::checkbox('permissions[' . $field . ']', 1, $record->hasPermission($field), ['class' => $field . ' toggle-switch', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => (strlen($name) * 12), 'data-height' => '20', 'data-on' => $name, 'data-off' => $name]) !!}
            </div>

        @endforeach

    @endif

    @if(!empty($config->permission_groups))

        <hr />

        @foreach($module->permission_groups as $group => $permissions)

            <h5>{{ $group }}</h5>

            @foreach($permissions as $field => $name)

                <div class="form-group">
                    {!! Form::hidden('permissions[' . $field . ']', false) !!}
                    {!! Form::checkbox('permissions[' . $field . ']', 1, $record->hasPermission($field), ['class' => $field . ' toggle-switch', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => (strlen($name) * 12), 'data-height' => '20', 'data-on' => $name, 'data-off' => $name]) !!}
                </div>


            @endforeach

        @endforeach

    @endif

@endif