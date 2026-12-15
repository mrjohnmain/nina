# Templates and views

## How a page finds its view

NINA's public controllers look for the site's view first, then their own:

```php
$view = view()->exists('post.index') ? view('post.index') : view('nina::post.index');
```

So there are two ways to change a page, and both replace NINA's view completely.

| Way | Put the file at | Use it for |
| --- | --- | --- |
| The same name | `resources/views/post/index.blade.php` | Public pages whose controller checks, which is most of them |
| Laravel's vendor override | `resources/views/vendor/nina/post/index.blade.php` | Any NINA view, including partials, other than the admin area's |

`php artisan nina:view post.index` starts you with a copy of the original in the second place.
Copies do not get later improvements to NINA's version, so override as little as you can. Selling is split into
small parts for this, listed in [Selling products](commerce.html).

## The public layout

`nina::layouts.app` provides the head, menu, notices, footer, modals and analytics. NINA's own
views extend the site's `layouts.app` if there is one, and this one if not.

| Section or variable | What it does |
| --- | --- |
| `@section('content')` | The page, inside `<main>` |
| `@section('head')` | Added to `<head>`, for fonts and meta tags |
| `@section('assets')` | Added to `<head>` after that, for one page's scripts and styles |
| `$title` | The page's title. Defaults to Home |
| `$body_class` | A class for `<body>` |

### Extending it

The usual way to give a site its own look is a layout of your own, which extends NINA's. Every NINA
page then picks it up:

```blade
{{-- resources/views/layouts/app.blade.php --}}
@extends('nina::layouts.app')

@section('head')
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
    @yield('page-head')
@endsection
```

As it is one level further down, `content` and `assets` from each page still reach NINA's layout.
Pages using your layout write `@extends('layouts.app')`.

### Replacing the menu and footer

The layout includes `common.menu` and `common.footer` from the site if they exist, so create either
to replace it:

```text
resources/views/common/menu.blade.php
resources/views/common/footer.blade.php
```

NINA's menu offers Register only when `nina.registration.mode` is `open`. NINA's versions are useful
starting points. `nina::common.nav.*` has a partial for each kind of
content, such as `nina::common.nav.page`, which can be included from your own menu.

### Replacing the layout completely

Write `resources/views/layouts/app.blade.php` without extending anything. It must then provide what
NINA's views rely on:

```blade
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('nina::common.head')
    @yield('head')
    @yield('assets')
</head>
<body>
    @include('nina::common.notices')
    @yield('content')
    @include('nina::common.modal')
    @include('nina::common.analytics')
</body>
</html>
```

`nina::common.head` holds the character set, CSRF token, title, social tags, icons and the
`@vite('resources/js/nina-app.js')` that loads NINA's and the site's assets.

## Partials

| View | What it holds |
| --- | --- |
| `nina::common.head` | Everything in `<head>` |
| `nina::common.menu` | The default navigation bar |
| `nina::common.footer` | The default footer |
| `nina::common.notices` | Success and error messages from the session |
| `nina::common.modal` | The containers that remote modals load into, once per page however often included |
| `nina::common.login` | The login form used in a modal, likewise |
| `nina::common.analytics` | Google Analytics, from the `google-analytics` setting |
| `nina::common.social` | Links from the social media settings |
| `nina::common.sidebar` | The default public sidebar |
| `nina::common.qr` | A QR code |
| `nina::common.parameter` | Form fields for a record's parameters |
| `nina::common.permission` | Form fields for a user's permissions |
| `nina::common.embed.*` | Cards and lists for embedding content in any page |
| `nina::common.embed.link.tiles` | Links as a grid, each with its first image and description. Takes `$links`, otherwise every active link |
| `nina::common.embed.product.gallery` | A product's photos, the first one large and zooming to full size under the pointer, with thumbnails that take its place when chosen. Takes `$sizes` for the main photo |
| `nina::common.embed.filters` | A form for narrowing a listing by the fields marked `filter` in nina.json, which the listing remembers. Takes `$type`, and `$category` |
| `nina::common.embed.filters-note` | On a record's page, what its listings were filtered by, with a link back. Needs `$record` |
| `nina::common.embed.opening-hours` | The `opening-hours` information as a table, from one line for each row such as `Tuesday to Saturday: 11am to 3pm`. Give `reference` for another record. `Widget::openingHours()` adds whether it is open now |
| `nina::form.modal` | A form for one of the modals, which `/form/{form}` returns to a `modal-toggle` link |
| `nina::common.nav.*` | Menu entries for each kind of content |

For example, to list the latest posts on a home page:

```blade
@include('nina::common.embed.posts', ['posts' => \MrJohnMain\Nina\Models\Post::visible()->latest('published_at')->limit(3)->get()])
```

Read an embed view before using it, to see what it expects. All of them are listed under
[Views](reference-views.html).

## Page templates

The `page` component lets editors choose a template for each page. They are listed in config,
with how many text areas each has:

```php
// config/nina.php
'page' => [
    'templates' => [
        'landing' => ['name' => 'Landing page', 'sections' => 2],
    ],
],
```

NINA looks for the view in this order:

1. `resources/views/page/templates/landing.blade.php` in the site
2. `nina::page.templates.landing`
3. `page.show` in the site
4. `nina::page.show`

In the template, `$page->content_1_parsed`, `content_2_parsed`, `content_3_parsed` and
`content_4_parsed` hold each section, and `$page->title` the title. See NINA's `one` to `four` for examples.

## The admin layout

Admin views extend `nina::layouts.admin`, and need `$title`.

| Section | What it does |
| --- | --- |
| `@section('content')` | The main column |
| `@section('assets')` | Added to `<head>` |
| `@section('prefix')` | Full width, above the main column |
| `@section('postfix')` | Full width, below the main column |

A site's own admin page extends it the same way, with its route in the `author`, `admin`, `super` or
`mega` middleware:

```blade
@extends('nina::layouts.admin')

@section('content')
    <h1>{{ $title }}</h1>
@endsection
```

To change NINA's admin screens, copy them with `nina:view`. To change only the wording of their
tooltips, publish the translations, as below.

## Shared variables and Blade syntax

Every view gets `$user`, which is the logged-in user or an empty one for a guest, so
`$user->isAdmin()` is always safe.

NINA adds one piece of Blade syntax, for running a statement:

```blade
{? $total = $items->count() ?}
```

The aliases `Form` and `Html` build forms, from `mrjohnmain/html`:

```blade
{!! Form::open(['route' => 'about.store', 'method' => 'post']) !!}
    {!! Form::text('name', '', ['class' => 'form-control']) !!}
{!! Form::close() !!}
```

Short names are registered for NINA's libraries, including `Text`, `Information`, `Setting`,
`Category`, `Tag`, `Menu`, `Util`, `Widget`, `Media`, `Product`, `Page`, `Post`, `Link`, `Gallery`
and `Calendar`.

## Translations

NINA's wording is namespaced, as in `__('nina::tooltip.menu.home')`. To change it, publish the files
and edit them. A site's `resources/lang` is for its own wording.

```bash
php artisan vendor:publish --provider="MrJohnMain\Nina\Providers\AppServiceProvider" --tag=lang
```

## A guide for your site

The `guide` component serves your own help pages, with next and previous links. List them in config,
and put a view for each at `resources/views/guide/ADDRESS.blade.php`:

```php
// config/nina.php
'guide' => [
    'pages' => [
        'start' => 'Getting started',
        'billing' => 'Paying for your account',
    ],
],
```

Each view receives `$heading`, `$pages`, `$page`, `$previous` and `$next`. The first page is at
`/guide`, and the others at `/guide/billing`.
