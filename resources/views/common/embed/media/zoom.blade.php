@if($parent->media()->count() > 1)

    <div class="main-image-container">

        @if($media = $parent->media()->first())

            <div class="zoom" data-url="{{ $media->full_url }}">

                {!! Html::image(route($media->image->type . '.image.width', [$media->id, $media->image->id, 600]), $media->clean_filename, ['class' => '']) !!}

            </div>

            <p>

                {!! link_to_route($media->image->type . '.image.full', 'View Full Image', [$media->id, $media->image->id], ['class' => 'full-image', 'target' => '_BLANK']) !!}

            </p>

        @endif

    </div>

    <div class="image-browse-container">

        <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="text/javascript">

            document.addEventListener('DOMContentLoaded', function() {

                $('.zoom-trigger').on('click', function() {

                    $('.zoom').trigger('zoom.destroy');
                    $('.zoom img').attr('src', $(this).data('preview-url'))
                    $('.zoom').zoom({ url: $(this).data('full-url') });

                    $('a.full-image').attr('href', $(this).data('full-url'));

                });

            });

        </script>

        <ul class="images">

            @foreach($parent->media as $index => $media)

                <li>
                    <a class="zoom-trigger" data-index="{{ $index }}" data-preview-url="{{ $media->image->preview_url }}" data-full-url="{{ $media->image->full_url }}">
                        {!! Html::image($media->image->thumbnail_url, $media->name, ['class' => '']) !!}
                    </a>
                </li>

            @endforeach

        </ul>

    </div>

@endif