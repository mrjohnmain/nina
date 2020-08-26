@if($parent->staticImages()->count() > 1)

    <div class="image-container">

        <script type="text/javascript">

            $().ready(function() {

                $('.zoom-trigger').on('click', function() {

                    $('.zoom').trigger('zoom.destroy');
                    $('.zoom img').attr('src', $(this).data('preview-url'))
                    $('.zoom').zoom({ url: $(this).data('full-url') });

                    $('a.full-image').attr('href', $(this).data('full-url'));

                });

            });

        </script>

        <div class="card">

            <div class="card-header">Images</div>

            <div class="card-body">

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

        </div>

    </div>

@endif