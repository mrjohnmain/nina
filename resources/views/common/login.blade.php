@once
@if(\Auth::check())

    <div class="modal login-modal no-clear fade" id="ajax-login" tabindex="-1" role="dialog" aria-labelledby="login-modal-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                {!! Form::open(['route' => ['ajax.login'], 'method' => 'post', 'class' => 'login ajax-form auth']) !!}
                    {!! Form::hidden('user_id', \Auth::id()) !!}

                    <div class="modal-header">
                        <h4 class="modal-title" id="login-modal-label">Login</h4>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="panel">
                            <p class="help-block">Your session has timed out. Re-enter your login details here to continue working.</p>

                            <div class="form-group">
                                <label>Email Address</label>
                                {!! Form::text('email', \Auth::user()->email, ['class' => 'form-control email']) !!}
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                {!! Form::password('password', ['class' => 'form-control password']) !!}
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer text-end">
                        {!! Form::submit('Login', ['class' => 'btn btn-md btn-secondary']) !!}
                    </div>

                {!! Form::close() !!}

            </div>
        </div>
    </div>

@endif
@endonce
