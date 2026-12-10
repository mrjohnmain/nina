{? $registration_tokens = \MrJohnMain\Nina\Models\RegistrationToken::orderBy($default_sort_column, $default_sort_direction)->get() ?}

@if($registration_tokens->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th scope="col">Email</th>
                    <th scope="col">Code</th>
                    <th scope="col">Sent At</th>
                    <th scope="col">Expires At</th>
                    <th scope="col" class="narrow" data-orderable="false"></th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Email</th>
                    <th>Code</th>
                    <th>Sent At</th>
                    <th>Expires At</th>
                    <th></th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($registration_tokens as $registration_token)

                    <tr class="record-container {{ $registration_token->expired ? 'bg-danger' : '' }}">
                        <td>{{ $registration_token->email }}</td>
                        <td>{{ $registration_token->code }}</td>
                        <td>{{ $registration_token->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $registration_token->expires_at->format('d/m/Y H:i') }}</td>

                        <td class="nobr">
                            <a href="{{ route('admin.registration-token.resend', [$registration_token->id]) }}" class="resend btn btn-xs btn-danger" title="Resend Registration Token">
                                <i class="fa fa-redo"></i>
                            </a>
                            <a href="{{ route('admin.registration-token.destroy', [$registration_token->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Registration Token" data-type="registration-token" data-load=".registration-token-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no registration tokens in the system</div>

@endif