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

The suite uses an in-memory SQLite connection and Laravel's array cache. Tests
must not connect to a production database, external Git remote, or live Nina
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

The tests intentionally do not run Nina's entire migration history or register
all of Nina's application service providers. That would turn unit tests into
host-application integration tests and pull unrelated third-party services
into the test bootstrap. Database-backed behaviour should be tested in focused
feature tests using explicit SQLite schemas and the relevant Nina models.

## CI

GitHub Actions runs `composer validate`, installs the package's dependencies,
and runs the same `composer test` command on pushes and pull requests.
