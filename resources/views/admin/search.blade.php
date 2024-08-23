@if($search_term && $has_search_data)

    <div class="tab-classic search-tabs" role="tabpanel">

        <ul class="nav nav-tabs" role="tablist">

            @if($search_data['users']->isNotEmpty())

                <li class="nav-item">
                    <a data-bs-toggle="tab" data-bs-target="#search-users" id="search-user-tab" class="nav-link">Users</a>
                </li>

            @endif

            @if($search_data['posts']->isNotEmpty())

                <li class="nav-item">
                    <a data-bs-toggle="tab" data-bs-target="#search-posts" id="search-post-tab" class="nav-link">Posts</a>
                </li>

            @endif

            @if($search_data['pages']->isNotEmpty())

                <li class="nav-item">
                    <a data-bs-toggle="tab" data-bs-target="#search-pages" id="search-page-tab" class="nav-link">Pages</a>
                </li>

            @endif

            @if($search_data['articles']->isNotEmpty())

                <li class="nav-item">
                    <a data-bs-toggle="tab" data-bs-target="#search-articles" id="search-article-tab" class="nav-link">Articles</a>
                </li>

            @endif

            @if($search_data['faqs']->isNotEmpty())

                <li class="nav-item">
                    <a data-bs-toggle="tab" data-bs-target="#search-faqs" id="search-faq-tab" class="nav-link">FAQs</a>
                </li>

            @endif

            @if($search_data['text']->isNotEmpty())

                <li class="nav-item">
                    <a data-bs-toggle="tab" data-bs-target="#search-text" id="search-text-tab" class="nav-link">Site Text</a>
                </li>

            @endif

        </ul>

        <div class="tab-content">

            @if($search_data['users']->isNotEmpty())

                <div id="search-users" class="tab-pane fade" role="tabpanel" aria-labelledby="search-user-tab">

                    @include('nina::admin.user.list', ['users' => $search_data['users']])

                </div>

            @endif

            @if($search_data['posts']->isNotEmpty())

                <div id="search-posts" class="tab-pane fade" role="tabpanel" aria-labelledby="search-post-tab">

                    @include('nina::admin.post.list', ['posts' => $search_data['posts']])

                </div>

            @endif

            @if($search_data['pages']->isNotEmpty())

                <div id="search-pages" class="tab-pane fade" role="tabpanel" aria-labelledby="search-page-tab">

                    @include('nina::admin.page.list', ['pages' => $search_data['pages']])

                </div>

            @endif

            @if($search_data['articles']->isNotEmpty())

                <div id="search-articles" class="tab-pane fade" role="tabpanel" aria-labelledby="search-article-tab">

                    @include('nina::admin.article.list', ['articles' => $search_data['articles']])

                </div>

            @endif

            @if($search_data['faqs']->isNotEmpty())

                <div id="search-faqs" class="tab-pane fade" role="tabpanel" aria-labelledby="search-faq-tab">

                    @include('nina::admin.faq.list', ['faqs' => $search_data['faqs']])

                </div>

            @endif

            @if($search_data['text']->isNotEmpty())

                <div id="search-text" class="tab-pane fade" role="tabpanel" aria-labelledby="search-text-tab">

                    @include('nina::admin.article.list', ['text' => $search_data['text']])

                </div>

            @endif

        </div>

    </div>

@endif