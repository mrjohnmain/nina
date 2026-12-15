{? $id = \Illuminate\Support\Str::random(6) ?}
<div class="widget nina-app nina-qr">

    @include('nina::widget.partials.bar', ['icon' => 'qrcode', 'title' => __('nina::widget.qr')])

    <div class="nina-app-body widget-element">

        {!! NoCaptcha::renderJs() !!}

        {!! Form::open(['route' => ['widget.store', ['qr']], 'method' => 'post', 'class' => 'form-submit widget-form d-grid gap-3', 'data-image' => 1]) !!}

            {!! Form::text('hny', '', ['class' => 'hny', 'tabindex' => -1, 'autocomplete' => 'off', 'aria-hidden' => 'true']) !!}

            <div>
                <label class="nina-app-label d-block" for="nina-qr-{{ $id }}-url">{{ __('nina::qr.url') }}</label>
                <input class="form-control url" id="nina-qr-{{ $id }}-url" name="url" placeholder="https://" autocomplete="off" required>
            </div>

            <div class="d-flex flex-wrap gap-3 align-items-end">
                @foreach(['style' => ['square', 'dot', 'round'], 'eye' => ['square', 'circle']] as $setting => $choices)
                    <div>
                        <span class="nina-app-label d-block">{{ __('nina::qr.' . $setting) }}</span>
                        <span class="nina-app-segments" role="radiogroup" aria-label="{{ __('nina::qr.' . $setting) }}">
                            @foreach($choices as $choice)
                                <input type="radio" name="{{ $setting }}" value="{{ $choice }}" id="nina-qr-{{ $id }}-{{ $setting }}-{{ $choice }}" @checked($loop->first)>
                                <label for="nina-qr-{{ $id }}-{{ $setting }}-{{ $choice }}">{{ __('nina::qr.' . $choice) }}</label>
                            @endforeach
                        </span>
                    </div>
                @endforeach

                <div class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" role="switch" name="gradient" value="1" id="nina-qr-{{ $id }}-gradient">
                    <label class="form-check-label" for="nina-qr-{{ $id }}-gradient">{{ __('nina::qr.gradient') }}</label>
                </div>
            </div>

            @if(!app()->isLocal())
                <div>
                    {!! NoCaptcha::display() !!}

                    @if (isset($errors) && $errors->has('g-recaptcha-response'))
                        <span class="help-block"><strong>{{ $errors->first('g-recaptcha-response') }}</strong></span>
                    @endif
                </div>
            @endif

            <div><button class="btn btn-primary" type="submit"><i class="fa-solid fa-qrcode me-1" aria-hidden="true"></i>{{ __('nina::qr.generate') }}</button></div>

        {!! Form::close() !!}

        <div class="widget-image-container nina-app-panel text-center d-none">

            <h3 class="h6 text-break"></h3>

            <div class="widget-image">

            </div>

        </div>

    </div>

</div>
