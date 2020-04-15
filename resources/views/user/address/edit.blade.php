<div class="margin-top">

    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" href="#address-billing" id="address-billing-tab" data-toggle="tab" aria-controls="address-billing" aria-selected="true">Billing Address</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#address-delivery" id="address-delivery-tab" data-toggle="tab" aria-controls="address-delivery" aria-selected="true">Delivery Address</a>
        </li>
    </ul>

    <div class="tab-content">

        <div class="tab-pane fade show active" id="address-billing" role="tabpanel" aria-labelledby="address-billing-tab">

            <div class="card">

                <div class="card-body">

                    @if($address_billing = $user_record->getAddress('billing'))

                        <div class="form-group">

                            {!! Form::text('line_1[billing]', $address_billing->line_1, ['placeholder' => 'Address Line 1', 'class' => 'form-control']) !!}

                        </div>

                        <div class="form-group">

                            {!! Form::text('line_2[billing]', $address_billing->line_2, ['placeholder' => 'Address Line 1', 'class' => 'form-control']) !!}

                        </div>

                        <div class="form-group">

                            {!! Form::text('town[billing]', $address_billing->town, ['placeholder' => 'Town', 'class' => 'form-control']) !!}

                        </div>

                        <div class="form-group">

                            {!! Form::text('county[billing]', $address_billing->county, ['placeholder' => 'County', 'class' => 'form-control']) !!}

                        </div>

                        <div class="form-group">

                            {!! Form::text('postcode[billing]', $address_billing->postcode, ['placeholder' => 'Postcode', 'class' => 'form-control']) !!}

                        </div>

                    @endif

                </div>

            </div>

        </div>

        <div class="tab-pane fade" id="address-delivery" role="tabpanel" aria-labelledby="address-delivery-tab">

            <div class="card">

                <div class="card-body">

                    @if($address_delivery = $user_record->getAddress('delivery'))

                        <div class="form-group">

                            <label>
                                {!! Form::hidden('use_address_billing', 0) !!}
                                {!! Form::checkbox('use_address_billing', 1, $address_delivery->use_billing, ['title' => 'Use Billing Address', 'class' => 'use-address-billing']) !!}
                                Use Billing Address
                            </label>
                        </div>

                        <div class="address-delivery {{ $address_delivery->use_billing ? 'hidden' : '' }}">

                            <div class="form-group">

                                {!! Form::text('line_1[delivery]', $address_delivery->line_1, ['placeholder' => 'Address Line 1', 'class' => 'form-control']) !!}

                            </div>

                            <div class="form-group">

                                {!! Form::text('line_2[delivery]', $address_delivery->line_2, ['placeholder' => 'Address Line 1', 'class' => 'form-control']) !!}

                            </div>

                            <div class="form-group">

                                {!! Form::text('town[delivery]', $address_delivery->town, ['placeholder' => 'Town', 'class' => 'form-control']) !!}

                            </div>

                            <div class="form-group">

                                {!! Form::text('county[delivery]', $address_delivery->county, ['placeholder' => 'County', 'class' => 'form-control']) !!}

                            </div>

                            <div class="form-group">

                                {!! Form::text('postcode[delivery]', $address_delivery->postcode, ['placeholder' => 'Postcode', 'class' => 'form-control']) !!}

                            </div>

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>