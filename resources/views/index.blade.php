@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Dashboard</div>

                <div class="card-body">

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <p>{!! \App\Helper\Text::embed('home') !!}</p>

                    @if($featured_designs->count())

                        <h3>Featured Designs</h3>

                        @foreach($featured_designs->chunk(3) as $design_chunk)

                            <div class="row">

                                @foreach($design_chunk as $design)

                                    <div class="col-sm-4">

                                        <div>
                                            <a href="{{ route('design.show', $design->id) }}" title="View Design">
                                                {!! Html::image(route('design.image.thumbnail', $design->id), $design->name . ' Thumbnail', ['class' => 'design-thumbnail']) !!}

                                            </a>
                                        </div>

                                        <div>
                                            <a href="{{ route('design.show', $design->id) }}" title="View Design">
                                                <strong>{{ $design->name }}</strong> by {{ $design->user->name }}
                                            </a>
                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @endforeach

                    @endif

                    @if($viewed_designs->count())

                        <h3>Most Viewed</h3>

                        @foreach($viewed_designs->chunk(3) as $design_chunk)

                            <div class="row">

                                @foreach($design_chunk as $design)

                                    <div class="col-sm-4">

                                        <div>
                                            <a href="{{ route('design.show', $design->id) }}" title="View Design">
                                                {!! Html::image(route('design.image.thumbnail', $design->id), $design->name . ' Thumbnail', ['class' => 'design-thumbnail']) !!}

                                            </a>
                                        </div>

                                        <div>
                                            <a href="{{ route('design.show', $design->id) }}" title="View Design">
                                                <strong>{{ $design->name }}</strong> by {{ $design->user->name }}
                                            </a>
                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @endforeach

                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
