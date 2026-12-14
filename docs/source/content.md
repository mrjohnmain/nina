# Content

## Records

Posts, articles, pages, products and FAQs are "collateral", and behave the same way.

| Rule | How it works |
| --- | --- |
| Live | `active`, with a `published_at` that is empty or in the past |
| Hidden from guests | `registered` on the record, or **any** of its categories being registered, even if it is also in a public one |
| Visible | Live for someone logged in. Live and not hidden for a guest |

```php
Post::visible()->latest('published_at')->get();   // What this person can see
Post::live()->get();                              // Live, regardless of who is looking
$post->is_visible;                                // For one record
$post->can_edit;                                  // Whether this person can change it
```

What a guest can see is cached on each record, so bulk changes in the database need
`php artisan cache:run`.

### Rich text

Content is sanitised when saved, removing scripts and event handlers while keeping formatting. Turn
this off with `nina.content.sanitise`, only if every editor is trusted. Show it with:

```blade
{!! $post->content_parsed !!}
{!! $post->abstract_parsed !!}
```

Rich text is shown as it was written. Plain text, such as information, has its line breaks kept, and the
`_slim` versions, such as `content_parsed_slim` and `content_2_parsed_slim`, take them out.

## Categories

Nested, and each can be used for products, posts, articles or any mix. They can be marked as
registered, which hides everything in them from guests, and users can be given categories too.

```blade
@foreach(Category::post() as $category)
    <a href="{{ route('post.category.index', $category->reference) }}">{{ $category->name }}</a>
@endforeach
```

| Method | Returns |
| --- | --- |
| `Category::post()`, `::product()`, `::article()` | The nested categories for that type |
| `Category::nested($type)` | The same, by name |
| `Category::visible($type)` | Those with something this person can see |
| `Category::root($type)` | The top level |

A record's address can include its category hierarchy, through `$post->category_url`. Counts are kept
up to date automatically, and `php artisan cache:run` rebuilds them.

## Tags and publish dates

Added to posts, articles and products, with listings of their own. `/post/tag/data` provides JSON for
a tag cloud, and `nina::common.embed.tag.*` and `nina::common.embed.publish-date.*` display them.

```php
Tag::visibleRecords('post', $tag);
PublishDate::post();
```

## Text, information and settings

Three places for values that people can change in the admin area:

| Library | Use it for | Use |
| --- | --- | --- |
| `Text` | Wording in a template | `{!! Text::embed('home') !!}` |
| `Information` | Facts about the site, such as its name | `{{ Information::get('site-name', config('app.name')) }}` |
| `Setting` | Technical values | `{{ Setting::get('google-analytics') }}` |

`Text::embed` and `Information::embed` return formatted text, so use `{!! !!}`. This formatting is
also available with `Util::parse($text)`:

| Write | To get |
| --- | --- |
| `**bold**` | Bold |
| `''italic''` | Italic |
| `__underlined__` | Underlined |
| `++larger++` | Larger |
| `---` | A line |
| `\|`, `\|\|`, `\|\|\|` at the start of a line | Indented by one, two or three levels |
| A web address | A link |

Use `Util::parsePlainText($text)` for anything written by someone who is not trusted to write HTML.

The settings NINA reads are `google-analytics`, `facebook`, `twitter`, `instagram`, `linkedin` and
`tiktok`. It also reads `site-name` and `site-description` from information.

`nina:install` and `migrate:data` add NINA's default text, so that its pages have wording from the
start. A site adds its own with a [data migration](extending.html).

## Images

Models with `Imageable` store images, which are resized on request and then cached.

```blade
<img src="{{ $post->thumbnailUrl() }}" alt="">
<img src="{{ $post->previewUrl() }}" alt="">
<img src="{{ $post->largeUrl() }}" alt="">

@foreach($post->images as $image)
    <img src="{{ $image->thumbnail_url }}" alt="">
@endforeach
```

Sizes are in `nina.image.dimensions`, and any other size is available by address. See
[Routing](routing.html). The library can pad, crop, scale and add watermarks. Files are under
`files/`, set by `nina.path`.

## Attached files

Models with `Fileable` keep files, served through `/article/{article}/file/{file}`, and
`nina::common.embed.file` displays one. Downloads check the record can be seen.

## Feeds and sitemaps

Models with `Feedable` can be listed in `config/feed.php`. NINA adds feed links to the head of pages
when any are set.

```php
// config/feed.php
return [
    'feeds' => [
        'blog' => [
            'items' => '\MrJohnMain\Nina\Models\Post@feedItems',
            'url' => 'blog',
            'title' => 'My blog',
            'description' => 'News from my site',
            'language' => 'en-GB',
            'view' => 'feed::atom',
            'format' => 'atom',
            'type' => 'application/atom+xml',
        ],
    ],
];
```

`php artisan sitemap:generate` crawls `APP_URL` and writes `public/sitemap.xml`.

## Short links

Short addresses that redirect anywhere, such as `https://mysite.com/url/SUMMER`, for printed
material and QR codes. Admins manage them at `/admin/url`, where changing where one goes leaves every
copy of it working.

| Rule | How it works |
| --- | --- |
| Codes | Stored in capitals, and typed in any case. One is made if you leave it empty |
| Allowed characters | Letters, numbers, dashes and underscores |
| Where they go | Only `http` and `https` addresses, through the admin form |
| Counting visits | Only with the `log` component on, which excludes robots. See `/admin/log/access` |

From code:

```php
use MrJohnMain\Nina\Library\Url;

$url = Url::generate('https://example.com/long', 'summer');  // False if the code is taken
$url = Url::generate('https://example.com/long', null);      // Makes a code
$url = Url::generateFromModel($post);                        // Goes to that post's page
$url->full_url;                                              // The address to share
$post->urls;                                                 // A record's short links
```

`Url::generate` trusts what it is given, so check any address that came from a visitor. A site's own
route for `url/{code}` replaces this one.

## YouTube

With `nina.youtube.api-key` set, `php artisan youtube:sync` copies a channel's new videos into the
`videos` table. `--all` includes unchanged ones, and `--post` also creates a post for each.
