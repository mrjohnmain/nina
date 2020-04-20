<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Rate</th>
                <th>Active</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Name</th>
                <th>Rate</th>
                <th>Active</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($vat_rates as $vat_rate)

                <tr>
                    <td>
                        {!! link_to_route('admin.vat-rate.edit', $vat_rate->name, [$vat_rate->id], ['title' => 'Click to edit Rate', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}
                    </td>
                    <td>{{ $vat_rate->value }}</td>
                    <td><i class="far fa-{{ $vat_rate->active ? 'check-' : '' }}square" title="{{ $vat_rate->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>