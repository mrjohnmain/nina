@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.information.create', 'Add New', [], ['title' => 'Click to create new site information', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="text-list" data-url="{{ route('admin.information.list') }}">

                @include('nina::admin.information.list')

            </div>

        </div>

    </div>

@endsection
