@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.link.create', 'Add New', [], ['title' => 'Click to create new link', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="link-list" data-url="{{ route('admin.link.list') }}">

                @include('nina::admin.link.list')

            </div>

            <div class="text-right margin-top">


            </div>

        </div>

    </div>

@endsection