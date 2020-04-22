@extends('nina::layouts.admin')

@section('sidebar-content')

    <p>{!! \MrJohnMain\Nina\Library\Util::sidebar('vat-rate') !!}</p>

    <p>{!! \MrJohnMain\Nina\Helpers\Text::embed('vat-rate-index') !!}</p>

@endsection

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.vat-rate.create', 'Add New', [], ['title' => 'Click to create Rate', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">
        <div class="card-header">{{ $title }}</div>

        <div class="card-body">
    
            <div class="vat-rate-list" data-url="{{ route('admin.vat-rate.list') }}">

                @include('nina::admin.vat-rate.list')

            </div>

        </div>

    </div>

@endsection
