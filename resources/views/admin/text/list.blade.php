<ul>

    @foreach(config('nina.site-text') as $key => $name)

        <li>
            @if($text = \App\Text::fromReference($key))

                {!! link_to_route('admin.text.edit', 'Edit Site Text for ' . $name, [$text->id], ['title' => 'Edit site text for ' . $name, 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}

            @else

                {!! link_to_route('admin.text.create', 'Create Site Text for ' . $name, ['reference' => $key], ['title' => 'Create site text for ' . $name, 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}

            @endif

        </li>

    @endforeach

</ul>