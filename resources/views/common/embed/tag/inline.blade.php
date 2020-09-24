@if($parent->tags()->count())

    <div class="tag-container">

        <ul>

            @foreach($parent->tags as $tag)

                <li>

                    {!! link_to_route($parent->type . '.tag.show', $tag->name, [$tag->name]) !!}

                </li>

            @endforeach

        </ul>

    </div>

@endif