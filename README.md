# Nina

Nina is a reusable Laravel application architecture package maintained by
MrJohnMain. It provides shared models, traits, libraries, helpers, services,
admin controllers, views, migrations and supporting assets for Nina-powered
sites.

## Package development

Nina is a Composer package and its tests do not require a consuming site. The
suite boots a minimal Laravel 13 application with Orchestra Testbench and uses
an in-memory SQLite database for database-level tests.

```bash
composer install
composer test
```

See [TESTING.md](TESTING.md) for the test setup, coverage command and CI details.

## Nina release manager

The admin release page is served at `/admin/version/release` in a consuming
Nina site. It reads the installed package version from the host site's
`composer.lock` and retrieves available tags from the Nina repository without
checking out or modifying the host site's Git working tree.

The installed-version and release-tag information is cached in Laravel's
application cache. Refresh it from the host application root with the Composer-installed Nina
command:

```bash
vendor/bin/nina nina:version-cache
```

Composer exposes this executable automatically through the package's `bin`
configuration. It locates the Laravel application and runs the requested
Artisan command as the site's service account (by default `_www`), using
`sudo` when necessary. If the web-server account has a different name, set
`NINA_CLI_USER` before running it, for example:

```bash
NINA_CLI_USER=www-data vendor/bin/nina nina:version-cache
```

`NINA_PROJECT_DIR` can be set if the application root cannot be detected
from the current directory or the installed binary location. `NINA_CLI_HOME`
(default `/tmp`) and `NINA_COMPOSER_HOME` (default
`storage/app/composer`) can override the corresponding runtime directories.

When the launcher is run by a different account from the service account, it
repairs ownership of the application directories used by Composer, Laravel and
the asset compiler before starting Artisan. This covers `vendor`, the Composer
cache, Laravel's framework and log directories, `bootstrap/cache`,
`public/build`, and `node_modules`. The repair is limited to those paths inside
the application; it does not recursively change ownership of the whole project
or uploaded application files. Set `NINA_FIX_OWNERSHIP=0` to disable this
preflight if required. The launcher therefore needs `sudo` permission to change
ownership as well as to run Artisan as the service account.

Run the command as an account that can access the Nina repository's read-only
SSH key and write to the host application's `storage` directory. It can also
be scheduled from the host application's scheduler, for example once daily;
when scheduled, run it directly as the service account so that `sudo` is not
required (and ownership repair is skipped).

During a web-triggered upgrade, the release form displays progress and disables
its submit button. Composer is run with `HOME` and `COMPOSER_HOME` set to
`storage/app/composer`, avoiding failures when the web-server account has no
Unix home directory. Ensure the host application's `storage` directory is
writable by that account.
