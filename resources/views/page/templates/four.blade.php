@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="page">

        <div class="title">

            <h1>{{ $page->title }}</h1>

        </div>

        <div class="row">

            <div class="col-lg-3">

                <div class="body-text">

                    {!! $page->content_1_parsed !!}

                </div>

            </div>

            <div class="col-lg-3">

                <div class="body-text">

                    {!! $page->content_2_parsed !!}

                </div>

            </div>

            <div class="col-lg-3">

                <div class="body-text">

                    {!! $page->content_3_parsed !!}

                </div>

            </div>

            <div class="col-lg-3">

                <div class="body-text">

                    {!! $page->content_4_parsed !!}

                </div>

            </div>

        </div>

    </div>

@endsection