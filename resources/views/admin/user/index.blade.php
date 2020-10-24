@extends('nina::layouts.admin')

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

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.user.create', 'Add New', [], ['title' => 'Click to create new User', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection