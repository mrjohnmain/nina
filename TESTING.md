# NINA package tests

NINA is tested as a Composer package. The test suite boots a lightweight Laravel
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
Tests must not connect to a production database, external Git remote, or live NINA
installation. Version-manager tests use a deliberately missing SSH key so
remote operations fail deterministically and can be asserted without network
access.

For code coverage, install Xdebug or PCOV and run:

```bash
composer test-coverage
```

For selling alone, which should stay above 99%:

```bash
composer test-commerce-coverage
```

## Test architecture

- `tests/TestCase.php` is the package-level Testbench base case.
- `tests/Unit/Helpers` covers date and registration-token helpers.
- `tests/Unit/Library` covers text/URL utilities and version-manager
  lockfile parsing, cache behaviour, and invalid upgrade requests.
- `tests/Unit/Localisation` covers currency formatting.
- `tests/Unit/Traits` checks the public API contracts of all 24 NINA traits.
- `tests/FeatureTestCase.php` boots NINA as a host application would, with
  its providers, routes and migrations.
- `tests/Feature/IntegrityTest.php` fails on routes, views and relations that
  point at things that no longer exist.
- `tests/Feature/PagesTest.php` visits every parameterless page as each kind of
  user.
- `tests/Feature/MigrationsTest.php` rolls back the baseline migrations.
- `tests/Feature/AdoptMigrationsTest.php` moves a database built from the old migration
  history onto the baseline, on MySQL only.
- `tests/Feature/Commerce` covers selling. `CommerceTestCase` has helpers for products, baskets,
  orders and signed webhooks, and `Support/FakeStripe` stands in for Stripe's servers below its
  SDK, so nothing reaches Stripe and the requests really sent are checked.
- `tests/Feature/SecurityTest.php` covers account, content and upload protections.
- `tests/Feature/DataIntegrityTest.php` covers saves that must not lose data, and
  image processing against real image files.

Unit tests do not run NINA's migrations or register its service providers, and
database-backed unit tests use explicit SQLite schemas. Anything that crosses those
layers belongs in a feature test extending `FeatureTestCase`.

## JavaScript

The browser widgets' logic is tested in Node 22 or newer, with nothing to install:

```bash
npm test
```

## In a browser

`tests/browser/smoke.mjs` drives a running site in Chrome, to catch what PHP tests cannot
see: script errors, libraries that fail to load and page behaviour. Run it after changing
JavaScript, and with `NINA_CSP=enforce` set on the site to check the Content Security Policy.
The instructions are at the top of the file.

`tests/browser/shop.mjs` buys something, from the product's page to the emails, and then sends and refunds it. It
runs against `tests/browser/shop-server.php`, a pretend shop which needs no database or Stripe account, and which
you can also click through yourself. Run it after changing anything about selling:

```bash
php tests/browser/shop-server.php ../mysite/public/build &
NINA_BROWSER_CHANNEL=chrome node tests/browser/shop.mjs
```

`tests/browser/panel.mjs` uses the admin area's Vue pages against the same pretend shop, which has to be started again first.
`NINA_WITHOUT=commerce,help` before the command starts one without those components:

```bash
NINA_CSP=enforce php tests/browser/shop-server.php ../mysite/public/build &
NINA_BROWSER_CHANNEL=chrome node tests/browser/panel.mjs
```

`tests/browser/media.mjs` does the same for choosing images from the media library, with `NINA_MEDIA=1` before the command.

`tests/browser/widgets.mjs` checks the timer, dice, checklist, notes, countdown and opening hours widgets, drawn
by their real views: keeping time across reloads and tabs, the dice's tumble, and reduced motion. It needs no site:

```bash
NINA_BROWSER_CHANNEL=chrome node tests/browser/widgets.mjs
```

`tests/browser/widget-screenshots.mjs` retakes the widgets' pictures in the documentation, from sample records
and with a built site's styles. Run it after changing how a widget looks, and then `composer docs`:

```bash
NINA_BROWSER_CHANNEL=chrome node tests/browser/widget-screenshots.mjs ../mysite/public/build
```

`tests/browser/docs-screenshots.mjs` retakes the screenshots in the documentation. Run it after changing how the admin area
looks, and then `composer docs`.

## CI

Bitbucket Pipelines (`bitbucket-pipelines.yml`) validates `composer.json`, audits
dependencies and runs the suite on both SQLite and MySQL for every push.

To run against MySQL locally, point the suite at a database it can wipe. Never
use one holding data you want to keep, because each test rebuilds its tables:

```bash
NINA_TEST_MYSQL_DATABASE=nina_test NINA_TEST_MYSQL_USERNAME=root vendor/bin/phpunit
```
