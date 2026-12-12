@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">

        @if(!$record->cancelled_at && !$record->shipped_at)

            @if($record->charged_at)
                <li class="mb-2">{!! link_to_route('admin.order.ship', 'Mark as Shipped', [$record->id], ['class' => 'btn btn-md btn-primary ajax-link', 'data-reload' => 'true', 'data-confirmation' => 'Mark this order as shipped, and email the customer?']) !!}</li>
            @elseif(!$record->payments()->awaitingStripe()->exists())
                <li class="mb-2">{!! link_to_route('admin.order.charge', 'Mark as Paid', [$record->id], ['class' => 'btn btn-md btn-secondary ajax-link', 'data-reload' => 'true', 'data-confirmation' => 'Mark this order as paid outside this site? This takes no money.']) !!}</li>
            @endif

            <li class="mb-2">{!! link_to_route('admin.order.cancel', $record->charged_at ? 'Cancel and Refund' : 'Cancel Order', [$record->id], ['class' => 'btn btn-md btn-danger ajax-link', 'data-reload' => 'true', 'data-confirmation' => $record->charged_at ? 'Cancel this order, returning everything the customer paid?' : 'Cancel this order?']) !!}</li>

        @endif

        <li>{!! link_to_route('admin.order.index', 'Back to Listing', [], ['title' => 'Back to listing']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card mb-3">

        <div class="card-header">{{ $record->reference }}, {{ $record->status }}</div>

        <div class="card-body">

            <dl class="row">

                <dt class="col-sm-3">Customer</dt>
                <dd class="col-sm-9">{{ $record->name ?: $record->user?->name }}{{ $record->user_id ? '' : ' (no account)' }}</dd>

                @if($email = $record->routeNotificationForMail())
                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9"><a href="mailto:{{ $email }}">{{ $email }}</a></dd>
                @endif

                @if($record->currency && !$record->currency->is_main)
                    <dt class="col-sm-3">Currency</dt>
                    <dd class="col-sm-9">{{ $record->currency->code }}, at {{ (float) $record->exchange_rate }} to the {{ \MrJohnMain\Nina\Localisation\Currency::code() }}</dd>
                @endif

                @if($record->telephone)
                    <dt class="col-sm-3">Telephone</dt>
                    <dd class="col-sm-9">{{ $record->telephone }}</dd>
                @endif

                @foreach(['Started' => $record->created_at, 'Ordered' => $record->ordered_at, 'Paid' => $record->charged_at, 'Shipped' => $record->shipped_at, 'Cancelled' => $record->cancelled_at] as $label => $date)
                    @if($date)
                        <dt class="col-sm-3">{{ $label }}</dt>
                        <dd class="col-sm-9">{{ $date->format('d/m/Y H:i') }}</dd>
                    @endif
                @endforeach

            </dl>

            @include('nina::order.details', ['order' => $record])

            @include('nina::order.addresses', ['order' => $record])

            @if($record->allParameters()->isNotEmpty())

                {!! Form::open(['route' => ['admin.order.parameters', $record->id], 'method' => 'PUT', 'class' => 'ajax-form order-parameters']) !!}

                    @include('nina::common.parameter', ['record' => $record])

                    <button type="submit" class="btn btn-sm btn-primary mt-2">Save Details</button>

                {!! Form::close() !!}

            @endif

        </div>

    </div>

    <div class="card">

        <div class="card-header">Payments</div>

        <div class="card-body">

            @forelse($record->payments as $payment)

                <div class="border-bottom pb-3 mb-3 order-payment">

                    <p class="mb-1">{{ $payment->reference }}, {{ $record->display($payment->cost) }}, {{ $payment->status }}</p>

                    @if($payment->provider_reference)
                        <p class="text-muted small mb-1">Stripe reference {{ $payment->provider_reference }}</p>
                    @endif

                    @if($payment->refunded > 0)
                        <p class="mb-1">{{ $record->display($payment->refunded) }} refunded</p>
                    @endif

                    @if($payment->charged_at && !$payment->refunded_at)

                        {!! Form::open(['route' => ['admin.order.payment.refund', $record->id, $payment->id], 'method' => 'POST', 'class' => 'ajax-form d-flex', 'data-reload' => 'true']) !!}
                            <label class="visually-hidden" for="refund-{{ $payment->id }}">Amount to refund</label>
                            {? $decimals = \MrJohnMain\Nina\Localisation\Currency::decimals($payment->currency) ?}
                            {? $left = number_format($payment->cost - $payment->refunded, $decimals, '.', '') ?}
                            <input type="number" id="refund-{{ $payment->id }}" name="amount" value="{{ $left }}" min="{{ 10 ** -$decimals }}" max="{{ $left }}" step="{{ 10 ** -$decimals }}" class="form-control form-control-sm w-auto me-2" required>
                            <button type="submit" class="btn btn-sm btn-danger">Refund</button>
                        {!! Form::close() !!}

                    @endif

                </div>

            @empty

                <p class="mb-0">{{ $record->cost > 0 ? 'None through this site.' : 'There was nothing to pay.' }}</p>

            @endforelse

        </div>

    </div>

@endsection
