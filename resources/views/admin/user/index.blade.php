@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.user.create', 'Add New', [], ['title' => 'Click to create new User', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="user-list" data-url="{{ route('admin.user.list') }}">

                @include('nina::admin.user.list')

            </div>

        </div>

    </div>

@endsection