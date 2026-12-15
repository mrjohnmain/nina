<div class="widget nina-app nina-booking">

    @include('nina::widget.partials.bar', ['icon' => 'calendar-check', 'title' => __('nina::widget.booking'), 'aside' => $appointment->name])

    <div class="nina-app-body">

        @if($times->isEmpty())

            <p class="nina-app-empty mb-0">{{ __('nina::booking.none') }}</p>

        @else

            @if($captcha) {!! NoCaptcha::renderJs() !!} @endif

            {!! Form::open(['route' => ['widget.store', ['booking', $appointment->id]], 'method' => 'post', 'class' => 'form-submit widget-form d-grid gap-3', 'data-hide-form' => 1, 'data-message-inline' => 1]) !!}

                {!! Form::text('hny', '', ['class' => 'hny', 'tabindex' => -1, 'autocomplete' => 'off', 'aria-hidden' => 'true']) !!}

                <div>
                    <label class="nina-app-label d-block" for="nina-booking-{{ $appointment->id }}-when">{{ __('nina::booking.when') }}</label>
                    <select class="form-select" id="nina-booking-{{ $appointment->id }}-when" name="occurs_at" required>
                        @foreach($times as $time)
                            {? $left = $appointment->capacity === null ? null : max(0, $appointment->capacity - $booked[$time->getTimestamp()]) ?}
                            <option value="{{ $time->toIso8601String() }}" @disabled($left === 0)>
                                {{ $time->format('D j M Y, H:i') }}@if($left !== null) &middot; {{ $left ? trans_choice('nina::booking.left', $left) : __('nina::booking.full') }}@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="nina-app-label d-block" for="nina-booking-{{ $appointment->id }}-name">{{ __('nina::booking.name') }}</label>
                        <input class="form-control" id="nina-booking-{{ $appointment->id }}-name" name="name" maxlength="255" autocomplete="name" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="nina-app-label d-block" for="nina-booking-{{ $appointment->id }}-email">{{ __('nina::booking.email') }}</label>
                        <input class="form-control" id="nina-booking-{{ $appointment->id }}-email" name="email" type="email" maxlength="255" autocomplete="email" required>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
                    @if($most > 1)
                        <div>
                            <label class="nina-app-label d-block" for="nina-booking-{{ $appointment->id }}-places">{{ __('nina::booking.places') }}</label>
                            <input class="form-control w-auto" id="nina-booking-{{ $appointment->id }}-places" name="places" type="number" min="1" max="{{ $most }}" value="1" required>
                        </div>
                    @endif

                    @if($captcha)
                        <div>{!! NoCaptcha::display() !!}</div>
                    @endif

                    <button class="btn btn-primary ms-auto" type="submit"><i class="fa-solid fa-calendar-check me-1" aria-hidden="true"></i>{{ __('nina::booking.book') }}</button>
                </div>

            {!! Form::close() !!}

        @endif

    </div>

</div>
