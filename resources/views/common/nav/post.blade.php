@if(Post::count())

    <li class="nav-item">
        <a class="nav-link" href="{{ route('post.index') }}" title="Posts">Posts</a>

        @if($post_categories = Category::post())

            <ul class="ml-auto">

                @foreach($post_categories as $level_one_category)

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('post.category.index', $level_one_category->path) }}" title="{{ $level_one_category->name }}">{{ $level_one_category->name }}</a>

                        @if($level_one_category->postChildren()->count())

                            <ul class="ml-auto">

                                @foreach($level_one_category->postChildren as $level_two_category)

                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('post.category.index', $level_two_category->path) }}" title="{{ $level_two_category->name }}">{{ $level_two_category->name }}</a>
                                    </li>

                                @endforeach

                            </ul>

                        @endif

                    </li>

                @endforeach

            </ul>

        @endif

    </li>

@endif