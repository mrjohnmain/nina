{? $vat_rates = \MrJohnMain\Nina\Models\VatRate::all() ?}

@if($vat_rates->isNotEmpty())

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

                    <tr href="{!! route('admin.vat-rate.edit', $vat_rate->id) !!}" class="modal-toggle" data-toggle="modal" data-target="#remote-modal" title="Click to edit VAT Rate">
                        <td>{{ $vat_rate->name }}</td>
                        <td>{{ $vat_rate->value }}</td>
                        <td data-order="{{ $vat_rate->active ? 1 : '' }}">
                            <i class="far fa-{{ $vat_rate->active ? 'check-' : '' }}square" title="{{ $vat_rate->active ? 'Active' : 'Inactive' }}"></i>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no VAT rates in the system</div>

@endif