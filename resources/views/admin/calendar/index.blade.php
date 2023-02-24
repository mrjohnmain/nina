@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.calendar.create', 'Add New', [], ['title' => 'Click to create new Calendar', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="calendar-list" data-url="{{ route('admin.calendar.list') }}">

                @include('nina::admin.calendar.list')

            </div>

        </div>

    </div>

@endsection