@if($parent->media()->count() > 1)

    <div class="image-browse-container">

        <script type="text/javascript">

            $().ready(function() {

                $('.carousel-trigger').on('click', function() {

                    $('#modal-{{ $parent->identifier }}').modal('show');

                    $('#carousel-{{ $parent->identifier }}').carousel($(this).data('index'));

                });

            });

        </script>

        <ul class="images">

            @foreach($parent->media as $index => $media)

                <li>
                    <a class="carousel-trigger" data-index="{{ $index }}">
                        {!! Html::image($media->image->thumbnail_url, $media->name, ['class' => '']) !!}
                    </a>
                </li>

            @endforeach

        </ul>

        <div class="modal modal-carousel fade" id="modal-{{ $parent->identifier }}" role="dialog" aria-hidden="true" data-target-index="1">

            <div class="modal-dialog" role="document">

                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="generic-label">{{ $parent->name }}</h4>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div id="carousel-{{ $parent->identifier }}" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">

                                @foreach($parent->media as $index => $media)

                                    <li data-target="#carousel-{{ $media->identifier }}" data-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></li>

                                @endforeach

                            </ol>
                            <div class="carousel-inner">

                                @foreach($parent->media as $index => $media)

                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        {!! Html::image(route($parent->type . '.image.height', [$media->id, $media->image->id, 400]), $media->name, ['class' => 'd-block w-100']) !!}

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

@endif