@extends('nina::layouts.admin')

@section('content')

    {? $index = 0 ?}

    <!-- /.row -->
    <div class="row">

        <div class="col-lg-12">

            <div class="card card-default">

                <div class="card-header">
                    <i class="fa fa-sign-in fa-fw"></i> Commit
                </div>

                <div class="card-body">

                    {!! Form::open(['route' => ['admin.version.commit'], 'method' => 'POST', 'class' => 'version-commit']) !!}

                        <div class="form-group">

                            <label>Version</label>

                            {!! Form::text('version', '', ['placeholder' => 'Version', 'class' => 'form-control', 'required' => 'required']) !!}

                        </div>

                        <div class="form-group">

                            <label>Email Address</label>

                            {!! Form::text('email', $user->email, ['placeholder' => 'Email Address', 'class' => 'form-control required email']) !!}

                        </div>

                        <div class="text-right">

                            {!! Form::submit('Commit', ['class' => 'btn btn-md btn-primary']) !!}

                        </div>

                    {!! Form::close() !!}

                </div>

            </div>

        </div>

    </div>

@endsection

@section('sidebar-content')

    Commit new versions to the repositories 

@endsection
