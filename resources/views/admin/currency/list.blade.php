{? $currencies = \MrJohnMain\Nina\Models\Currency::all() ?}

@if($currencies->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Symbol</th>
                    <th>Exchange Rate</th>
                    <th class="narrow" data-orderable="false">Active</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Name</th>
                    <th>Symbol</th>
                    <th>Exchange Rate</th>
                    <th>Active</th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($currencies as $currency)

                    <tr href="{{ route('admin.currency.edit', [$currency->id]) }}" title="Click to view currency" class="modal-toggle record-container" data-toggle="modal" data-target="#remote-modal">
                        <td>{{ $currency->name }}</td>
                        <td>{{ $currency->symbol }}</td>
                        <td>{{ $currency->exchange_rate }}</td>
                        <td class="center" data-order="{{ $currency->active ? 1 : '' }}"><i class="far fa-{{ $currency->active ? 'check-' : '' }}square" title="{{ $currency->active ? 'Active' : 'Inactive' }}"></i>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no currencies in the system</div>

@endif