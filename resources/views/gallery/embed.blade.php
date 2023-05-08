<div class="gallery-show-container">

    <div class="card">

        <div class="card-header">

            <h1>{{ $gallery->name }}</h1>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-9 col-sm-12 main-section">

                    <div class="main-image-container">

                        @include('nina::common.gallery.embed-simple')

                    </div>

                </div>

                <div class="col-md-3 col-sm-12 content-container">

                    {!! $gallery->content_parsed !!}

                </div>

            </div>

        </div>

    </div>

</div>
