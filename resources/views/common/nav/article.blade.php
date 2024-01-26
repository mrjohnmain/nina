@if(Article::visible()->count())

    <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="{{ route('article.index') }}" id="article-dropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Articles">Articles</a>

        @include('nina::common.nav.category.parent', ['categories' => Category::articleVisibleNested(), 'type' => 'article'])

    </li>

@endif