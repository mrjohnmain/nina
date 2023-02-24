@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.setting.create', 'Add New', [], ['title' => 'Click to create new setting', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="setting-list" data-url="{{ route('admin.setting.list') }}">

                @include('nina::admin.setting.list')

            </div>

        </div>

    </div>

@endsection
