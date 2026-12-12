# Extending a site

A site should hold only what is unique to it. This page shows where each kind of thing goes.

## The service provider

`app/Providers/AppServiceProvider.php` is the one provider NINA loads for a site. It is where almost
everything is hooked in.

```php
namespace App\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;
use MrJohnMain\Nina\Library\Erasure;
use MrJohnMain\Nina\Library\Health;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Observers
        \App\Design::observe(\App\Observers\DesignObserver::class);

        // Middleware aliases
        $this->app['router']->aliasMiddleware('design.access', \App\Http\Middleware\DesignAccess::class);

        // Extra health checks
        Health::check('engine', fn() => app(\App\Services\Engine::class)->check(), 60);

        // Scheduled commands
        $this->callAfterResolving(Schedule::class, fn(Schedule $schedule) => $schedule->command('site:tidy')->daily());

        // Tables to clear when an account closes
        Erasure::register('design_reports');
    }
}
```

Commands in `app/Console/Commands` load automatically.

## Models

Extend `SiteModel` for an owner and a place in a sequence, which are filled in automatically if the
table has `user_id` and `sequence` columns:

```php
namespace App;

class Design extends \MrJohnMain\Nina\Models\SiteModel
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
}
```

`MrJohnMain\Nina\Models\Base` is the same without those. Every model gets `$guarded = ['id']`, and
`$record->type` and `$record->class_name` from its class's name.

### Traits to add

Each adds behaviour to any model whose table has the right columns. All of them are listed in the
[PHP reference](reference-php.html).

| Trait | Needs | Gives |
| --- | --- | --- |
| `Active` | `active` | `->active()`, `->inactive()` |
| `Referenceable` | `reference` | `::findByReference()` |
| `Identifiable` | `identifier` | A generated identifier, and `::findByIdentifier()` |
| `Sequenced` | `sequence` | The next sequence on create, `->sequenced()` |
| `Orderable` | `name` | `->ordered()`, alphabetically |
| `Ownable` | `user_id` | `user()`, `isMine()`, and access through `can_edit` and `can_delete` |
| `Editable` | | `can_edit` and `can_delete` for authors and above |
| `Super` | | `can_edit` and `can_delete` for super users only |
| `Featurable` | `featured` | `->featured()`, `->unfeatured()` |
| `Highlightable` | `highlight` | `->highlighted()`, `->unhighlighted()` |
| `Parameterable` | | Extra fields from [nina.json](nina-json.html#fields-on-records) |
| `Permissionable` | | `->permitted()` |
| `Viewable` | `views` | A view counter, and `flagViewed()` |
| `Contentable` | `content`, `abstract` | Sanitised rich text, and `content_parsed` |
| `Imageable` | | Uploaded images |
| `Fileable` | | Attached files |
| `Mediable` | | Items from the media library |
| `Categorisable` | | Categories |
| `Feedable` | | `feedItems()` and `toFeedItem()`, for RSS |

## Your own user model

Create `app/User.php`, which NINA finds automatically, and use it everywhere it needs a user:

```php
namespace App;

class User extends \MrJohnMain\Nina\Models\User
{
    public function designs()
    {
        return $this->hasMany(Design::class);
    }

    // Removes what only this site knows about, when an account closes
    protected function beforeClosing()
    {
        $this->designs()->forceDelete();
    }
}
```

In NINA's code and yours, get it with `MrJohnMain\Nina\Helpers\User::model()`. A different class
name also works, by setting `auth.providers.users.model`.

## Controllers

Have a base controller extend NINA's, for `sendSuccess()`, `sendFailure()` and `sendResponse()`:

```php
namespace App\Http\Controllers;

class Controller extends \MrJohnMain\Nina\Http\Controllers\Controller
{
}
```

Traits in `MrJohnMain\Nina\Traits\Controller` give a controller whole sets of actions:

| Trait | Adds |
| --- | --- |
| `Image`, `ImageAdmin` | Serving and managing a record's images |
| `File`, `FileAdmin` | Serving and managing a record's files |
| `Media` | Attaching media library items |
| `Category`, `Tag`, `PublishDate` | Listings for a record type |
| `RunsBackgroundTasks` | [Background tasks](background-tasks.html) |
| `TypeFromRoute` | Takes the record type from the component group of the route |
| `JSON` | The `send*` methods |

## Replacing core classes

`Site::create` uses a site's class wherever one exists, in place of NINA's:

| Site's class | Replaces |
| --- | --- |
| `App\Http\Kernel` | `MrJohnMain\Nina\Http\Kernel`, for changing the middleware stack |
| `App\Console\Kernel` | `MrJohnMain\Nina\Console\Kernel` |
| `App\Exceptions\Handler` | `MrJohnMain\Nina\Exceptions\Handler` |

Extend NINA's version in each case. For a few middleware or scheduled commands,
`AppServiceProvider` is simpler.

## Migrations

NINA's load from the package, and a site's own go in `database/migrations` as usual.

A site's migration adding to `users` should check first, as NINA's baseline may already have the
column on a new install:

```php
if (! Schema::hasColumn('users', 'phone')) {
    Schema::table('users', fn (Blueprint $table) => $table->string('phone')->nullable());
}
```

Data migrations, which add rows, go in `database/data` and run with `php artisan migrate:data`.
A file with the same name as one of NINA's replaces it.

```php
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        \MrJohnMain\Nina\Models\Text::create(['name' => 'Home', 'reference' => 'home', 'content' => '', 'active' => true]);
    }
};
```

Do not create users in one, particularly with a known password. `nina:install` is for that.

## Selling

What a site can bind, listen for and replace is in [Selling products](commerce.html#changing-how-it-works), with
complete examples in [Shop recipes](shop-recipes.html).

## Testing a site

Laravel's testing tools work as usual, and a site's tests need no MySQL. A new site has none, and
[Test your shop](shop-recipes.html#test-your-shop) has a `phpunit.xml` and a first test to start from. NINA's `tests/browser/smoke.mjs` drives a running site
in a real browser, for what PHP tests cannot see:

```bash
npm install --no-save playwright-core
NINA_URL=http://mysite NINA_EMAIL=you@example.com NINA_PASSWORD=... node tests/browser/smoke.mjs
```
