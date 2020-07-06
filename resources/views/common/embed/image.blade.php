@if($parent->staticImages()->count())

    <div class="card">

        <div class="card-header">Images</div>

        <div class="card-body">

            <ul class="files">

                @foreach($parent->staticImages as $image)

                    <li>
                        <a href="{{ $image->url }}">
                            {!! Html::image($image->thumbnail, $image->name, ['class' => '']) !!}
                        </a>
                    </li>

                @endforeach

            </ul>

        </div>

    </div>

@endif