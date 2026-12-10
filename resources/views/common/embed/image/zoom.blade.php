@if($parent->staticImages()->count() > 1)

    <div class="main-image-container">

        @if($image = $parent->staticImages()->first())

            <div class="zoom" data-url="{{ $image->full_url }}">

                {!! Html::image(route($image->type . '.image.width', [$parent->id, $image->id, 600]), $image->clean_filename, ['class' => '']) !!}

            </div>

            <p>

                {!! link_to_route($image->type . '.image.full', 'View Full Image', [$parent->id, $image->id], ['class' => 'full-image', 'target' => '_BLANK']) !!}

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

            @foreach($parent->staticImages as $index => $image)

                <li>
                    <a class="zoom-trigger" data-index="{{ $index }}" data-preview-url="{{ $image->preview_url }}" data-full-url="{{ $image->full_url }}">
                        {!! Html::image($image->thumbnail_url, $image->clean_filename, ['class' => '']) !!}
                    </a>
                </li>

            @endforeach

        </ul>

    </div>

@endif