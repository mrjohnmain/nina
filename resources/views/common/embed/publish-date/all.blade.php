<div class="date-container date-container-all">

    <ul>

        @foreach(PublishDate::{$type}() as $date)

            <li>

                {!! link_to_route($type . '.publish-date.show', $date->published_at->format('F Y'), [$date->reference]) !!}

            </li>

        @endforeach

    </ul>

</div>