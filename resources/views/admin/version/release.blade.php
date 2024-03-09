@extends('nina::layouts.admin')

@section('content')

    {? $index = 0 ?}

    <!-- /.row -->

    <div class="row">

        <div class="col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header">
                    <h2>Release</h2>
                </div>
                <div class="card-body">
                    Current Branch: {{ Git::current() }}
                </div>
                <div class="card-footer">
                    {!! link_to_route('admin.version.do-release', 'Update to latest version', [], ['class' => 'btn btn-sm btn-primary ajax-link', 'data-confirmation' => 'Are you sure you wish to update?']) !!}
                </div>
            </div>
        </div>

    </div>

@endsection

@section('sidebar-content')

    Update the application

@endsection
