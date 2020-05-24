@if(Article::count())

    <li class="nav-item">
        <a class="nav-link" href="{{ route('article.index') }}" title="Articles">Articles</a>

        @if($article_categories = Category::article())

            <ul class="ml-auto">

                @foreach($article_categories as $level_one_category)

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('article.category.index', $level_one_category->path) }}" title="{{ $level_one_category->name }}">{{ $level_one_category->name }}</a>

                        @if($level_one_category->articleChildren()->count())

                            <ul class="ml-auto">

                                @foreach($level_one_category->articleChildren as $level_two_category)

                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('article.category.index', $level_two_category->path) }}" title="{{ $level_two_category->name }}">{{ $level_two_category->name }}</a>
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