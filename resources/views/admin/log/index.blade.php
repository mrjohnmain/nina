@extends('nina::layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div>

                @include('nina::admin.log.small.access')

            </div>

            <div class="margin-top">

                @include('nina::admin.log.small.post')

            </div>

            <div class="margin-top">

                @include('nina::admin.log.small.product')

            </div>

            <div class="margin-top">

                @include('nina::admin.log.small.category')

            </div>

        </div>

    </div>

@endsection
