# Routing

## Where routes come from

Routes load in this order, and the **last one registered for an address or a name wins**:

1. `/health`, from NINA, outside the `web` group
2. NINA's `routes/web.php`
3. The site's `routes/web.php`

So a site overrides any NINA page by registering the same address. For example, to replace the home
page:

```php
Route::get('/', 'HomeController@index')->name('home');
```

Every route in a site's `routes/web.php` has the `web` middleware, and controller names are relative
to `App\Http\Controllers`:

```php
Route::get('about', 'AboutController@show')->name('about');
Route::resource('design', DesignController::class);
```

The other files Laravel knows about, `routes/api.php` and `routes/channels.php`, are not loaded.
`routes/console.php` is, if it exists.

## Components and routes

NINA wraps each feature's routes in its component:

```php
\MrJohnMain\Nina\Library\Component::routes('post', function() {
    Route::resource('post', PostController::class)->only(['index', 'show']);
});
```

A site can do the same with any of its own routes, and they then follow that component's switch.

| When the component is | By default | With `nina.routes.only-enabled-components` |
| --- | --- | --- |
| On | The routes work | The routes work |
| Off | The routes exist, and redirect home | The routes do not exist |

Turning that setting on stops wildcard addresses such as `gallery/{gallery}` from catching a site's
own routes. A link to a route that no longer exists is then an error, so check a site's views first
and guard such links:

```blade
@if(Route::has('gallery.index'))
    <a href="{{ route('gallery.index') }}">Gallery</a>
@endif
```

Two names cover several components:

| Name | Is on when any of these is |
| --- | --- |
| `content` | `post`, `page`, `article`, `faq`, `text`, `gallery` |
| `category` | Any of those, or `product` |

## Middleware

### Access

These need `auth` before them, as they assume someone is logged in. They redirect home if the user's
level is too low. See [Users and access](users.html).

| Alias | Minimum level |
| --- | --- |
| `auth` | Logged in |
| `author` | 1 |
| `admin` | 2 |
| `super` | 3 |
| `mega` | 4 |

```php
Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin'], function() {
    Route::resource('report', Admin\ReportController::class);
});
```

### Other aliases

| Alias | What it does |
| --- | --- |
| `component:name` | Redirects home unless the component is on |
| `log` | Records the visit, when the `log` component is on |
| `image` | Serves images from the cache and limits how many new sizes one visitor can request |
| `guest` | Redirects logged-in users to `nina.auth.home` |
| `signed` | Needs a valid signature |
| `throttle:60,1` | Limits requests |
| `verified` | Needs a confirmed email address |
| `password.confirm` | Asks for the password again |
| `can:...` | Laravel's authorisation |

A site adds its own in its `AppServiceProvider`:

```php
public function boot()
{
    $this->app['router']->aliasMiddleware('design.access', \App\Http\Middleware\DesignAccess::class);
}
```

### The web group

Every request through the `web` group passes through, in order: cookie encryption, sessions, CSRF
checks, route binding and security headers, then NINA's Content Security Policy, the check that
deactivated users are logged out, sharing `$user` with views, and the cookie consent banner.

Host checks run before all of it, for every request. See [Security](security.html).

## What NINA registers

All of them are in the [route reference](reference-routes.html). The patterns are:

| Address | Name | What it serves |
| --- | --- | --- |
| `/` | `home` | The home page, `nina::index`, which a site usually replaces |
| `/login`, `/register`, `/logout`, `/password/*` | Laravel's auth names | Authentication |
| `/health` | `health` | A JSON health check |
| `/post`, `/post/{post}` | `post.index`, `post.show` | A public listing and record, likewise for `article`, `product`, `gallery` and `calendar` |
| `/post/category/{references}` | `post.category.index` | Records in a category path |
| `/post/tag/{name}` | `post.tag.show` | Records with a tag |
| `/post/publish-date/{name}` | `post.publish-date.show` | Records from a month |
| `/page/{page}` | `page.show` | A page, by ID or reference |
| `/admin` | `admin.index` | The dashboard |
| `/admin/post` | `admin.post.*` | An admin resource, with a table and a form |
| `/guide/{page?}` | `guide` | The site's guide |
| `/pricing`, `/billing/*` | `pricing`, `billing.*` | Paid plans |
| `/account` | `account`, `account.destroy` | Viewing and closing an account |
| `/task/{id}`, `/task/{id}/result` | `task.show`, `task.result` | A background task's progress |
| `/widget/{reference}/{id?}` | `widget.store` | A widget's form submission |
| `/widget-usage/{type}` | `widget.usage` | A widget's script reporting a use, such as a roll of the dice |
| `/calendar/{calendar}/events` | `calendar.events` | A calendar's events between `start` and `end`, for FullCalendar |
| `/newsletter/{token}/confirm`, `/newsletter/{token}/unsubscribe` | `newsletter.confirm`, `newsletter.unsubscribe` | Joining and leaving a newsletter |
| `/url/{code}` | `url.show` | Redirects a [short link](content.html) |

### Images

Each record type gets routes for its images at each size, so that a view can ask for exactly what it
needs. New sizes are made once, then served from the cache.

| Address, after `/post/image/{parent_id}/{image_id}` | Name | Result |
| --- | --- | --- |
| `/thumbnail`, `/preview`, `/large`, `/full` | `post.image.thumbnail` and so on | The sizes in `nina.image.dimensions` |
| `/width/{width}` | `post.image.width` | That width, keeping its shape |
| `/height/{height}` | `post.image.height` | That height, keeping its shape |
| `/scale/{width}/{height}` | `post.image.scale` | Fits inside both |
| `/pad/{width}/{height}` | `post.image.pad` | Exactly that size, with a background |
| `/crop/{width}/{height}` | `post.image.crop` | Exactly that size, cropped |

```blade
<img src="{{ route('post.image.crop', [$post->id, $image->id, 400, 300]) }}" alt="">
```

Products and articles use `/product/{product_id}/image/{image_id}/full` for the named sizes, and
`/product/{parent_id}/{image_id}/crop/{width}/{height}` for the others.

### Actions that change something are POST only

Logging out, closing a help ticket, resending an invitation and other actions that change something
do not accept GET. Links to them need class `post-link` or `ajax-link`, as described in
[Frontend assets](frontend.html). A form works too.

```blade
<a href="{{ route('logout') }}" class="post-link">Log out</a>
```

## Adding to the admin area

```php
Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin', 'as' => 'admin.'], function() {
    Route::resource('report', Admin\ReportController::class);
});
```

See [The admin area](admin.html).
