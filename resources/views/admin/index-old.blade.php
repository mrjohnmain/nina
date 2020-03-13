@extends('layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="card">
                        <div class="card-header bg-primary">
                            <div class="row">
                                <div class="col-sm-3">
                                    <a href="{{ route('admin.user.index') }}">
                                        <i class="fa fa-users fa-5x"></i>
                                    </a>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \App\User::count() }}</div>
                                    <div>Users</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-primary">
                            <a href="{{ route('admin.user.index') }}">
                                View Details
                                <div class="float-right"><i class="fa fa-arrow-circle-right"></i></div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="card">
                        <div class="card-header bg-green">
                            <div class="row">
                                <div class="col-sm-3">
                                    <a href="{{ route('admin.registration-token.index') }}">
                                        <i class="fa fa-user-plus fa-5x"></i>
                                    </a>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \App\RegistrationToken::pending()->count() }}</div>
                                    <div>Pending Registrations</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-green">
                            <a href="{{ route('admin.registration-token.index') }}">
                                View Details
                                <div class="float-right"><i class="fa fa-arrow-circle-right"></i></div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row margin-top">
                <div class="col-md-6 col-sm-12">
                    <div class="card">
                        <div class="card-header bg-yellow">
                            <div class="row">
                                <div class="col-sm-3">
                                    <a href="{{ route('admin.help.index') }}">
                                        <i class="fa fa-medkit fa-5x"></i>
                                    </a>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \App\Help::open()->count() }}</div>
                                    <div>Open Help Tickets</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-yellow">
                            <a href="{{ route('admin.help.index') }}">
                                View Details
                                <div class="float-right"><i class="fa fa-arrow-circle-right"></i></div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="card">
                        <div class="card-header bg-red">
                            <div class="row">
                                <div class="col-sm-3">
                                    <a href="{{ route('admin.faq.index') }}">
                                        <i class="fa fa-question fa-5x"></i>
                                    </a>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \App\Faq::count() }}</div>
                                    <div>FAQs</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-red">
                            <a href="{{ route('admin.faq.index') }}">
                                View Details
                                <div class="float-right"><i class="fa fa-arrow-circle-right"></i></div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row margin-top">

                <div class="col-md-12 col-sm-12">

                    @include('admin.log.small.access')

                </div>

            </div>

        </div>

    </div>

@endsection

@section('sidebar-content')

    {!! nl2br(htmlentities(\App\Text::textFromReference('admin'))) !!}

@endsection
