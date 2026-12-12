@if($config = \MrJohnMain\Nina\Library\Permission::load())

    @if(!empty($config->permissions))

        <hr />

        @foreach($config->permissions as $field => $name)

            <div class="form-group">
                {!! Form::hidden('permissions[' . $field . ']', false) !!}
                <div class="form-check form-switch">
{!! Form::checkbox('permissions[' . $field . ']', 1, $record->hasPermission($field), ['class' => 'form-check-input ' . $field . ' toggle-switch', 'role' => 'switch', 'aria-label' => $name]) !!}
<label class="form-check-label ms-2">{{ $name }}</label>
</div>
            </div>

        @endforeach

    @endif

    @if(!empty($config->permission_groups))

        <hr />

        @foreach($config->permission_groups as $group => $permissions)

            <h5>{{ $group }}</h5>

            @foreach($permissions as $field => $name)

                <div class="form-group">
                    {!! Form::hidden('permissions[' . $field . ']', false) !!}
                    <div class="form-check form-switch">
{!! Form::checkbox('permissions[' . $field . ']', 1, $record->hasPermission($field), ['class' => 'form-check-input ' . $field . ' toggle-switch', 'role' => 'switch', 'aria-label' => $name]) !!}
<label class="form-check-label ms-2">{{ $name }}</label>
</div>
                </div>


            @endforeach

        @endforeach

    @endif

@endif