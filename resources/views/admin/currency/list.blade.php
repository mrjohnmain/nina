<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Symbol</th>
                <th>Exchange Rate</th>
                <th>Active</th>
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

                <tr>
                    <td>
                        {!! link_to_route('admin.currency.edit', $currency->name, [$currency->id], ['title' => 'Click to edit Rate', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}
                    </td>
                    <td>{{ $currency->symbol }}</td>
                    <td>{{ $currency->exchange_rate }}</td>
                    <td><i class="far fa-{{ $currency->active ? 'check-' : '' }}square" title="{{ $currency->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>