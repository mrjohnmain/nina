@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">

        <li>{!! link_to_route('admin.voucher.create', 'Add New', [], ['title' => 'Click to create voucher', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-bs-toggle' => 'modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-body">

            <div class="voucher-list" data-url="{{ route('admin.voucher.list') }}">

                @include('nina::admin.voucher.list')

            </div>

        </div>

    </div>

@endsection
