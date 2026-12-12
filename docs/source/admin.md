# The admin area

At `/admin`, for users at level 1 and above. It has a dashboard, a menu and search. What is listed
depends on the components that are on, and on the user's level.

## Standard screens

Most resources have the same parts:

| Address | Shows |
| --- | --- |
| `/admin/post` | A page with a table |
| `/admin/post/list` | The table alone, for reloading |
| `/admin/post/data` | The table's JSON, for DataTables |
| `/admin/post/create`, `/admin/post/{id}/edit` | Forms, usually in a modal |
| `/admin/post/full`, `/admin/post/full/{id}` | A full-screen editor, for content |

They are built on `MrJohnMain\Nina\Http\Controllers\Admin\Controller`, which provides `index`, `list`,
`data` and `show`, and whose views are `nina::admin.{route name}.*`.

## Adding your own screen

A route, in the site's `routes/web.php`:

```php
Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin', 'as' => 'admin.'], function() {
    Route::resource('report', Admin\ReportController::class)->only(['index']);
});
```

A controller:

```php
namespace App\Http\Controllers\Admin;

class ReportController extends \App\Http\Controllers\Controller
{
    public function index()
    {
        return view('admin.report.index')
            ->with('title', 'Reports')
            ->with('reports', \App\Report::latest()->paginate(20));
    }
}
```

And a view:

```blade
@extends('nina::layouts.admin')

@section('content')
    <h1>{{ $title }}</h1>
    {{ $reports->links() }}
@endsection
```

Adding it to the menu means overriding the menu partial:

```bash
php artisan nina:view admin.common.menu
```

Copies do not gain later changes to NINA's version, so keep an eye on it when upgrading.

## Changing a screen

```bash
php artisan nina:view --list=admin.post
php artisan nina:view admin.post.index
```

## Who can see what

| Level | Adds |
| --- | --- |
| Author | Dashboard, search, text, pages, posts, articles, FAQs, links, galleries, media, categories, tags, QR codes, and their own content |
| Admin | Users, short links, image modifiers, registration tokens, calendars, forms, responses, products, purchase links, commerce, help and logs |
| Super | Settings and information |
| Mega | Releases |

The [route reference](reference-routes.html) shows the middleware on each one.

## Releases

`/admin/version/release`, for mega users, shows what is installed and installs new releases. See
[Operations](operations.html).
