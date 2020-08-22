@if($parent->staticImages()->count())

    <div class="image-container">

        <script type="text/javascript">

            $().ready(function() {

                $('.carousel-trigger').on('click', function() {

                    $('#modal-{{ $parent->identifier }}').modal('show');

                    $('#carousel-{{ $parent->identifier }}').carousel($(this).data('index'));

                });

            });

        </script>

        <div class="card">

            <div class="card-header">Images</div>

            <div class="card-body">

                <ul class="images">

                    @foreach($parent->staticImages as $index => $image)

                        <li>
                            <a class="carousel-trigger" data-index="{{ $index }}">
                                {!! Html::image($image->thumbnail_url, $image->clean_filename, ['class' => '']) !!}
                            </a>
                        </li>

                    @endforeach

                </ul>

            </div>

            <div class="modal fade" id="modal-{{ $parent->identifier }}" role="dialog" aria-hidden="true" data-target-index="1">

                <div class="modal-dialog" role="document">

                    <div class="modal-content">

                        <div class="modal-header">
                            <h4 class="modal-title" id="generic-label">{{ $parent->name }}</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div id="carousel-{{ $parent->identifier }}" class="carousel slide" data-ride="carousel">
                                <ol class="carousel-indicators">

                                    @foreach($parent->staticImages as $index => $image)

                                        <li data-target="#carousel-{{ $parent->identifier }}" data-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></li>

                                    @endforeach

                                </ol>
                                <div class="carousel-inner">

                                    @foreach($parent->staticImages as $index => $image)

                                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                            {!! Html::image(route($parent->type . '.image.height', [$image->imageable_identifier, $image->id, 400]), $image->name, ['class' => 'd-block w-100']) !!}

                                        </div>

                                    @endforeach

                                </div>
                                <a class="carousel-control-prev" href="#carousel-{{ $parent->identifier }}" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carousel-{{ $parent->identifier }}" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endif