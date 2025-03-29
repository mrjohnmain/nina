<div class="widget">

    <div class="widget-element">

        <div class="widget-image-container">

            <h3></h3>

            <div class="widget-image">

            </div>

        </div>

        {!! NoCaptcha::renderJs() !!}

        {!! Form::open(['route' => ['widget.store', ['qr']], 'method' => 'qr', 'class' => 'form-submit widget-form', 'data-image' => 1]) !!}

            {!! Form::text('hny', '', ['class' => 'hny']) !!}

            <div class="form-group">

                <label>Style</label>
                {!! Form::radio('style', 'square', true) !!} Square
                {!! Form::radio('style', 'dot') !!} Dot
                {!! Form::radio('style', 'round') !!} Round

            </div>
            <div class="form-group">

                <label>Eye</label>
                {!! Form::radio('eye', 'square', true) !!} Square
                {!! Form::radio('eye', 'circle') !!} Circle

            </div>
            <!--
            <div class="form-group">

                <label>Margin</label>
                {!! Form::radio('margin', '1', true) !!} 1
                {!! Form::radio('margin', '2') !!} 2
                {!! Form::radio('margin', '3') !!} 3
                {!! Form::radio('margin', '4') !!} 4

            </div>
            <div class="form-group">

                <label>Size</label>
                {!! Form::radio('size', '1', true) !!} 1
                {!! Form::radio('size', '2') !!} 2
                {!! Form::radio('size', '3') !!} 3
                {!! Form::radio('size', '4') !!} 4

            </div>
            -->
            <div class="form-group">

                <label>Gradient</label>
                {!! Form::checkbox('gradient', 1, false) !!}

            </div>

            <div class="form-group">

                <label>Text/URL</label>
                {!! Form::text('url', '', ['class' => 'url']) !!}

            </div>

            @if(config('app.env') != 'local')
            
                <div class="form-group">

                    {!! NoCaptcha::display() !!}

                    @if ($errors->has('g-recaptcha-response'))

                        <span class="help-block">
                            <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                        </span>

                    @endif

                </div>

            @endif

            <div class="text-end mt-3">

                {!! Form::submit('Generate', ['class' => 'btn btn-md btn-primary']) !!}

            </div>

        {!! Form::close() !!}

    </div>

</div>