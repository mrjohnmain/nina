@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ $title }}</div>

                <div class="card-body">

                    {!! Form::open(['route' => ['help.store'], 'method' => 'post', 'files' => true, 'class' => 'help-update']) !!}

                        <div class="form-group">

                            {!! Form::text('name', '', ['placeholder' => 'Subject', 'class' => 'form-control', 'required' => 'required']) !!}

                        </div>

                        <div class="form-group">

                            {!! Form::textarea('content', '', ['placeholder' => 'Help Request', 'class' => 'form-control', 'required' => 'required']) !!}

                        </div>

                        <div class="form-group">

                            {!! Form::label('Supporting File') !!}
                            {!! Form::file('file') !!}

                        </div>

                        <div class="text-right margin-top">

                            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

                        </div>

                    {!! Form::close() !!}
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Information</div>

                <div class="card-body">
                    
                    <div class="form-text text-muted">


                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection

@section('sidebar-actions')

    <ul class="list-unstyled">

        <li>{!! link_to_route('help.index', 'Cancel', [], ['title' => 'Cancel ticket', 'class' => 'cancel']) !!}</li>

    </ul>

@endsection

@section('sidebar-content')

    <p>All submitted help ticket will receive a reply. Please bear with us at times of high load.</p>

    <p>You can also check out the {!! link_to_route('faq.index', 'FAQs', [], ['title' => 'Frequently Asked Questions']) !!} to see if there is an answer to your query there</p>

    <p>{!! \MrJohnMain\Nina\Helpers\Text::embed('help-create') !!}</p>

@endsection
