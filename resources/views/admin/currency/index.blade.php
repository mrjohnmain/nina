@extends('nina::layouts.admin')

@section('content')

@section('sidebar-content')

    <p>{!! \MrJohnMain\Nina\Library\Util::sidebar('currency') !!}</p>

    <p>{!! \MrJohnMain\Nina\Helpers\Text::embed('currency-index') !!}</p>

@endsection

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.currency.create', 'Add New', [], ['title' => 'Click to create Currency', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

    <div class="card">
        <div class="card-header">{{ $title }}</div>

        <div class="card-body">
    
            <div class="currency-list" data-url="{{ route('admin.currency.list') }}">

                @include('nina::admin.currency.list')

            </div>

        </div>

    </div>

@endsection
