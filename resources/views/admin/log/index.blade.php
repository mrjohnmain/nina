@extends('nina::layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div>

                @include('nina::admin.log.small.access')

            </div>

            <div class="margin-top">

                @include('nina::admin.log.small.import')

            </div>

            <div class="margin-top">

                @include('nina::admin.log.small.export')

            </div>

        </div>

    </div>

@endsection
