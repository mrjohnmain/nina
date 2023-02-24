@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.form.create', 'Add New', [], ['title' => 'Click to create new Form', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="form-list" data-url="{{ route('admin.form.list') }}">

                @include('nina::admin.form.list')

            </div>

        </div>

    </div>

@endsection