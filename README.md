# NINA

NINA stands for **NINA: InterNet Architecture**. It is a reusable Laravel application architecture package maintained by
MrJohnMain. It provides shared models, traits, libraries, helpers, services,
admin controllers, views, migrations and supporting assets for NINA-powered
sites.

## Documentation

The full documentation is in `docs/site`. Open `docs/site/index.html`, or run
`php artisan nina:docs` from a site. Create a new site with `php ../nina/bin/nina-new mysite`.
Sources are in `docs/source`, and `composer docs` rebuilds them.

## Package development

NINA is a Composer package and its tests do not require a consuming site. The
suite boots a minimal Laravel 13 application with Orchestra Testbench and uses
an in-memory SQLite database for database-level tests.

```bash
composer install
composer test
```

See [TESTING.md](TESTING.md) for the test setup, coverage command and CI details.

## NINA release manager

The admin release page is served at `/admin/version/release` in a consuming
NINA site. It reads the installed package version from the host site's
`composer.lock` and retrieves available tags from the NINA repository without
checking out or modifying the host site's Git working tree.

The installed-version and release-tag information is cached in Laravel's
application cache. Refresh it from the host application root with the Composer-installed NINA
command:

```bash
vendor/bin/nina nina:version-cache
```

Composer exposes this executable automatically through the package's `bin`
configuration. It locates the Laravel application and runs the requested
Artisan command as the site's service account, using
`sudo` when necessary. The default target is the account invoking the launcher. If the web-server account has a different name, set
`NINA_CLI_USER` to the account used by the site's PHP/web service before running it. For example, on a server where the deployment account is `ec2-user` and the PHP service runs as `frankenphp`:

```bash
NINA_CLI_USER=frankenphp NINA_SHARED_GROUP=frankenphp vendor/bin/nina nina:version-cache
```

On a local macOS setup where the PHP service account is `_www` and both accounts share the `staff` group:

```bash
NINA_CLI_USER=_www NINA_SHARED_GROUP=staff vendor/bin/nina nina:version-cache
```

The launcher does not assume that either account or group has a particular name. If `NINA_SHARED_GROUP` is omitted, it looks for a group shared by the invoking account and service account, preferring the service account's primary group. The invoking account must already belong to that group; on Amazon Linux, for example, add the deployment account with `sudo usermod -aG frankenphp ec2-user`, then log out and back in before running the launcher.

`NINA_PROJECT_DIR` can be set if the application root cannot be detected
from the current directory or the installed binary location. `NINA_CLI_HOME`
(default `/tmp`) and `NINA_COMPOSER_HOME` (default
`storage/app/composer`) can override the corresponding runtime directories.

Before starting Artisan, the launcher repairs shared permissions for the
application directories used by Composer, Laravel and the asset compiler. It keeps each
file's existing owner, assigns a group shared by the developer and service
accounts, grants both the owner and shared group read/write access (and directory
traversal; existing executable files remain executable), and sets the setgid bit on directories so new files inherit the
shared group. This covers `composer.json`, `composer.lock`, `vendor`, the
Composer cache, Laravel's framework and log directories, `bootstrap/cache`,
`public/build`, `public/vendor`, `public/vendor/mrjohnmain`, and `node_modules`. The repair is
limited to those paths inside the application; it does not change ownership of
the whole project or uploaded application files. Set `NINA_SHARED_GROUP` to a
group both accounts belong to if automatic detection is unsuitable. Set
`NINA_FIX_OWNERSHIP=0` to disable this preflight. When the launcher is run by a different account from the service account, it
needs `sudo` permission to change group permissions and to run Artisan as the
service account. When run as the service account itself, it attempts the
permission repair directly. Files created by the launcher and its child processes are created
with a group-writable umask, allowing either account to work with them later.

For commands run directly in a developer shell (rather than through the NINA
launcher or web updater), use `umask 0002` for the session so newly-created
files remain group-writable too.

Run the command as an account that can access the NINA repository's read-only
SSH key and write to the host application's `storage` directory. It can also
be scheduled from the host application's scheduler, for example once daily;
when scheduled, run it as an account that can repair the shared permissions; if it runs as the service account, it attempts the repair directly or via `sudo` when available.

### How an upgrade runs

The release page only records a request. The work is done by a job,
`php artisan nina:upgrade`, so that it can outlast any web request. The job:

1. takes a lock, so only one upgrade can ever run at a time
2. refuses a symlinked development checkout
3. backs up the installed package and Composer files
4. enters maintenance mode, and installs the release with Composer
5. runs migrations, then compiles the site's assets
6. leaves maintenance mode, whether or not everything succeeded

If Composer fails, the previous version is restored automatically. If the job is
killed part way, the release page reports it, and this restores the previous
version:

```bash
php artisan nina:upgrade --recover
```

The page follows progress while the site shows its maintenance page, and it is
safe to close. `php artisan nina:upgrade 1.2.3` upgrades directly from a shell.

### Who runs the job

`NINA_UPGRADE_RUNNER` sets who runs it, and has two values:

- `detached` (the default) starts the job from the web request, under the web
  server's account. It needs no set-up, but that account must be able to write to
  `vendor` and read the deploy key, which turns any file-write bug into running
  code.
- `scheduled` leaves the job to the deployment account's crontab. **This is the
  recommended setting**, because the web server's account then needs neither:

```cron
* * * * * cd /path/to/site && php artisan nina:upgrade --pending >> /dev/null 2>&1
```

A request nobody picks up within an hour expires, and the page says so.

Composer runs with `HOME` and `COMPOSER_HOME` set to `storage/app/composer`,
avoiding failures when the account has no Unix home directory. Ensure the host
application's `storage` directory is writable by that account.


## Upgrading a site

Run `php ../nina/bin/nina-upgrade --apply` from the site. See [UPGRADING.md](UPGRADING.md).

## Extending a site

A site should hold only what is unique to it. See "Thinning a site" in
[UPGRADING.md](UPGRADING.md) for what NINA supplies, and what can be configured rather than
written.

### Database tables

NINA's migrations load from the package, with one baseline for each component in
`database/migrations/baseline`, so a site only has the tables it uses and a release's
migrations always run with that release. `database/migrations/legacy` holds the old history,
for `nina:adopt-migrations` to bring existing databases up to date, and can go once every
site has moved across.


### Configuration

A site's published `config/nina.php` is merged over NINA's defaults at every level,
so it only needs the values it changes, and gains new settings automatically.

### Your own user model

Set `auth.providers.users.model` to a class extending `MrJohnMain\Nina\Models\User`.
NINA uses it throughout, through `MrJohnMain\Nina\Helpers\User::model()`.

### Routes for only the components a site uses

By default NINA registers every route, and those for disabled components redirect
home. With `nina.routes.only-enabled-components` on they are not registered at all, so
their wildcard URLs, such as `gallery/{gallery}`, cannot catch a site's own routes.

Check a site's own views first: a link to a disabled component's route becomes an
error, where it used to redirect home. Guard these with `Route::has()`.

### Open registration

`nina.registration.mode` is `invite` by default, where a registration token is
required. `open` lets anyone register, and invitation links keep working.
`nina.registration.captcha` then asks for a captcha outside the local environment.
`nina.auth.email-verification` registers Laravel's email verification routes.

### Closing accounts

`MrJohnMain\Nina\Library\Erasure::forUser($user)` removes what an account leaves
behind across NINA's tables, without deleting the account itself. A site adds its own
tables with `Erasure::register('table')`. NINA's own test fails if a new table holding
personal data is not either cleared or listed with a reason for keeping it.

### Logs

Request logging only runs with the `log` component on. `php artisan nina:prune-logs`
removes rows older than `nina.log.retention-days`, and should be scheduled by any site
keeping logs. The default keeps them for ever, so choose a period that matches your
privacy policy.

## Frontend assets

NINA-driven host applications use the shared `nina-config` build workflow. It
combines NINA's frontend/admin JavaScript and Sass with the corresponding
site-owned assets into three Vite entry points:

- `resources/js/nina-app.js`, for public pages
- `resources/js/nina-panel.js`, for NINA's own admin pages, which sites cannot add to
- `resources/js/nina-admin.js`, for the admin pages a site adds

The generated files are created by `./compile` before Vite runs and should not
be edited or committed. The package's default Blade layouts reference these
entry points; custom host layouts should use the same paths. CSS is imported by
the generated JavaScript entries, so Laravel's `@vite` directive emits the
compiled stylesheets as well as the JavaScript.
