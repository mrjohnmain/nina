@if(Post::visible()->count())

    <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="post-dropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Posts">Posts</a>

        @include('nina::common.nav.category.parent', ['categories' => Category::postVisibleNested(), 'type' => 'post'])

    </li>

@endif