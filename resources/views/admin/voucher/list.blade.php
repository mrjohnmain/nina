{? $vouchers = \MrJohnMain\Nina\Models\Voucher::orderBy('name')->get() ?}

@if($vouchers->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Code</th>
                    <th scope="col">Discount</th>
                    <th scope="col">Dates</th>
                    <th scope="col">Uses</th>
                    <th scope="col">Usable</th>
                    <th scope="col" class="narrow" data-orderable="false"></th>
                </tr>
            </thead>
            <tbody>

                @foreach($vouchers as $voucher)

                    <tr href="{{ route('admin.voucher.edit', $voucher->id) }}" title="Click to edit voucher" class="modal-toggle record-container">
                        <td>{{ $voucher->name }}</td>
                        <td>{{ $voucher->reference }}</td>
                        <td>{{ $voucher->summary() }}</td>
                        <td>{{ $voucher->start_at?->format('d/m/Y H:i') ?? 'Any time' }} to {{ $voucher->end_at?->format('d/m/Y H:i') ?? 'any time' }}</td>
                        <td>{{ $voucher->uses }}{{ $voucher->max_uses ? ' of ' . $voucher->max_uses : '' }}</td>
                        <td class="center" data-order="{{ $voucher->usable ? 1 : '' }}"><i class="far fa-{{ $voucher->usable ? 'check-' : '' }}square" title="{{ $voucher->usable ? 'Usable' : 'Not usable' }}"></i></td>
                        <td><button type="button" href="{{ route('admin.voucher.destroy', $voucher->id) }}" data-type="voucher" class="btn btn-xs btn-danger delete" aria-label="Delete {{ $voucher->name }}"><i class="fa fa-trash"></i></button></td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no vouchers in the system</div>

@endif
