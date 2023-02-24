@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.faq.create', 'Add New', [], ['title' => 'Click to create new FAQ', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="faq-list" data-url="{{ route('admin.faq.list') }}">

                @include('nina::admin.faq.list')

            </div>

            <div class="text-right mt-3">


            </div>

        </div>

    </div>

@endsection