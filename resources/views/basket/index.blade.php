@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

@section('sidebar-content')

    <p>{!! \MrJohnMain\Nina\Helpers\Text::embed('basket-index') !!}</p>

@endsection

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ $title }}</div>

                <div class="card-body">

                </div>

            </div>
        </div>

        <div class="col-md-4">

            @include('nina::common.sidebar')

        </div>
    </div>
</div>

@endsection
