<div class="widget nina-app nina-newsletter">

    @include('nina::widget.partials.bar', ['icon' => 'envelope-open-text', 'title' => __('nina::widget.newsletter')])

    <div class="nina-app-body">

        @if($captcha) {!! NoCaptcha::renderJs() !!} @endif

        {!! Form::open(['route' => ['widget.store', ['newsletter', $list]], 'method' => 'post', 'class' => 'form-submit widget-form d-grid gap-2', 'data-hide-form' => 1, 'data-message-inline' => 1]) !!}

            {!! Form::text('hny', '', ['class' => 'hny', 'tabindex' => -1, 'autocomplete' => 'off', 'aria-hidden' => 'true']) !!}

            <label class="nina-app-label" for="nina-newsletter-{{ $list }}">{{ __('nina::newsletter.email') }}</label>
            <div class="nina-app-add">
                <input class="form-control" id="nina-newsletter-{{ $list }}" name="email" type="email" maxlength="255" autocomplete="email" required>
                <button class="btn btn-primary text-nowrap" type="submit"><i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i>{{ __('nina::newsletter.sign-up') }}</button>
            </div>

            @if($captcha)
                <div>{!! NoCaptcha::display() !!}</div>
            @endif

        {!! Form::close() !!}

    </div>

    <div class="nina-app-foot">{{ __('nina::newsletter.privacy') }}</div>

</div>
