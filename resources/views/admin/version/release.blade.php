@extends('nina::layouts.admin')

@section('content')

    <div class="row">

        <div class="col-lg-6 col-md-6">

            {!! Form::open(['route' => ['admin.version.release'], 'method' => 'post', 'class' => 'version-release ajax-form']) !!}

                <div class="card">
                    <div class="card-header">
                        <h2>Release</h2>
                    </div>
                    <div class="card-body">
                        Current Release: <span class="current">{{ Git::current() }}</span>

                        {!! Form::select('tag', Git::tags(), (Git::current() ?? null), ['placeholder' => 'Select...', 'class' => 'form-control']) !!}

                    </div>

                    <div class="card-footer">

                        {!! Form::submit('Release', ['class' => 'btn btn-md btn-primary', 'data-confirmation' => 'Are you sure you wish to release?']) !!}

                    </div>
                </div>

            {!! Form::close() !!}

        </div>

    </div>

@endsection

@section('sidebar-content')

    Update the application

@endsection
