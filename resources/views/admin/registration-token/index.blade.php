@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.registration-token.create', 'Add New', [], ['title' => 'Click to create new Registration Token', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="registration-token-list" data-url="{{ route('admin.registration-token.list') }}">

                @include('nina::admin.registration-token.list')

            </div>

        </div>

    </div>

@endsection