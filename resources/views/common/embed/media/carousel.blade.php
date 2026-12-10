@if($parent->media()->count() > 1)

    <div class="image-browse-container">

        <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="text/javascript">

            document.addEventListener('DOMContentLoaded', function() {

                $('.carousel-trigger-{{ $parent->identifier }}').on('click', function() {

                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-{{ $parent->identifier }}')).show();

                    bootstrap.Carousel.getOrCreateInstance(document.getElementById('carousel-{{ $parent->identifier }}')).to($(this).data('index'));

                });

            });

        </script>

        <ul class="images">

            @foreach($parent->media as $index => $media)

                <li>
                    <a class="carousel-trigger carousel-trigger-{{ $parent->identifier }}" data-index="{{ $index }}">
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

                        <div id="carousel-{{ $parent->identifier }}" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">

                                @foreach($parent->media as $index => $media)

                                    <button data-bs-target="#carousel-{{ $parent->identifier }}" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}" aria-label="Image {{ $index + 1 }}"></button>

                                @endforeach

                            </div>
                            <div class="carousel-inner">

                                @foreach($parent->media as $index => $media)

                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        {!! Html::image(route($parent->type . '.image.height', [$media->id, $media->image->id, 400]), $media->name, ['class' => 'd-block w-100']) !!}
                                        

                                    </div>

                                @endforeach

                            </div>
                            <a class="carousel-control-prev" data-bs-target="#carousel-{{ $parent->identifier }}" role="button" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </a>
                            <a class="carousel-control-next" data-bs-target="#carousel-{{ $parent->identifier }}" role="button" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endif