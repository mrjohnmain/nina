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
application cache. Refresh it from the host application root with:

```bash
php artisan nina:version-cache
```

The command can be scheduled from the host application's scheduler, for
example once daily. The command must run under an account that can access the
Nina repository's read-only SSH key and write to the host application's
`storage` directory.

During a web-triggered upgrade, the release form displays progress and disables
its submit button. Composer is run with `HOME` and `COMPOSER_HOME` set to
`storage/app/composer`, avoiding failures when the web-server account has no
Unix home directory. Ensure the host application's `storage` directory is
writable by that account.
