# Nina package tests

Nina is tested as a Composer package. The test suite boots a lightweight Laravel
application through [Orchestra Testbench](https://packages.tools/testbench), so
there is no consuming/host application, MySQL server, or manually maintained
Laravel bootstrap required.

## Requirements

- PHP 8.4 or newer (matching the package's Laravel 13 dependency)
- Composer
- PHP extensions required by Laravel and `pdo_sqlite`

## Install and run

From the package root:

```bash
composer install
composer test
```

By default the suite uses an in-memory SQLite connection and Laravel's array cache.
Tests must not connect to a production database, external Git remote, or live Nina
installation. Version-manager tests use a deliberately missing SSH key so
remote operations fail deterministically and can be asserted without network
access.

For code coverage, install Xdebug or PCOV and run:

```bash
composer test-coverage
```

## Test architecture

- `src/Tests/TestCase.php` is the package-level Testbench base case.
- `src/Tests/Unit/Helpers` covers date and registration-token helpers.
- `src/Tests/Unit/Library` covers text/URL utilities and version-manager
  lockfile parsing, cache behaviour, and invalid upgrade requests.
- `src/Tests/Unit/Localisation` covers currency formatting.
- `src/Tests/Unit/Traits` checks the public API contracts of all 24 Nina traits.
- `src/Tests/FeatureTestCase.php` boots Nina as a host application would, with
  its providers, routes and migrations.
- `src/Tests/Feature/IntegrityTest.php` fails on routes, views and relations that
  point at things that no longer exist. It lists unfinished commerce code by name,
  so entries should be removed as that work is completed.
- `src/Tests/Feature/PagesTest.php` visits every parameterless page as each kind of
  user.
- `src/Tests/Feature/MigrationsTest.php` rolls back every migration, on MySQL only.
- `src/Tests/Feature/SecurityTest.php` covers account, content and upload protections.

Unit tests do not run Nina's migrations or register its service providers, and
database-backed unit tests use explicit SQLite schemas. Anything that crosses those
layers belongs in a feature test extending `FeatureTestCase`.

## CI

Bitbucket Pipelines (`bitbucket-pipelines.yml`) validates `composer.json`, audits
dependencies and runs the suite on both SQLite and MySQL for every push.

To run against MySQL locally, point the suite at a database it can wipe. Never
use one holding data you want to keep, because each test rebuilds its tables:

```bash
NINA_TEST_MYSQL_DATABASE=nina_test NINA_TEST_MYSQL_USERNAME=root vendor/bin/phpunit
```
