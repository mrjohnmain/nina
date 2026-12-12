{? $currencies = \MrJohnMain\Nina\Models\Currency::all() ?}

@if($currencies->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Symbol</th>
                    <th scope="col">Code</th>
                    <th scope="col">Exchange Rate</th>
                    <th scope="col" class="narrow" data-orderable="false">Active</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Name</th>
                    <th>Symbol</th>
                    <th>Code</th>
                    <th>Exchange Rate</th>
                    <th>Active</th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($currencies as $currency)

                    <tr href="{{ route('admin.currency.edit', [$currency->id]) }}" title="Click to view currency" class="modal-toggle record-container">
                        <td>{{ $currency->name }}</td>
                        <td>{{ $currency->symbol }}</td>
                        <td>{{ $currency->code ?: 'None, so not sold in' }}</td>
                        <td>{{ $currency->is_main ? 'The main currency' : $currency->rate }}</td>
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