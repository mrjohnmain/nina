<table class="table table-responsive-sm table-striped">
    <thead>
        <tr>
            <th>Email</th>
            <th>Code</th>
            <th>Used At</th>
            <th class="narrow"></th>
        </tr>
    </thead>

    @foreach($registration_tokens as $registration_token)

        <tr class="record-container">
            <td>{{ $registration_token->email }}</td>
            <td>{{ $registration_token->code }}</td>
            <td>{{ $registration_token->used_at ? $registration_token->used_at->format('d/m/Y') : '' }}</td>
            <td>
                <a href="{{ route('admin.registration-token.destroy', [$registration_token->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Registration Token" data-type="registration token" data-load=".registration-token-list">
                    <i class="fa fa-trash"></i>
                </a>
            </td>
        </tr>

    @endforeach

    <tfoot>
        <tr>
            <th>Email</th>
            <th>Code</th>
            <th>Used At</th>
        </tr>
    </tfoot>
</table>