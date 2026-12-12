# Repository update notes

This repository snapshot combines the NINA release-manager work and the
package-level test-suite work from the preceding updates.

## Release manager

- Added cached version and release-tag status in `VersionManager`.
- Added the `nina:version-cache` Artisan command and registered it with NINA's
  application service provider.
- Added a progress state for release upgrades: disabled submit button, spinner,
  in-page message and the existing waiting notification.
- Set Composer's `HOME` and `COMPOSER_HOME` to `storage/app/composer` for
  non-interactive upgrades running under web-server accounts without a home
  directory.

## Package test suite

- Added Orchestra Testbench so tests boot a disposable Laravel application from
  inside this package; a host application is not needed.
- Configured PHPUnit 11 and Composer test scripts.
- Configured an in-memory SQLite database and array cache for tests.
- Added 30 direct tests plus a data-provider contract check covering all 24
  NINA traits; selected database-backed trait scopes are exercised against
  SQLite.
- Added GitHub Actions to install dependencies and run the package suite.
- Removed Composer post-install Artisan commands, which cannot run in a
  standalone package repository with no host `artisan` file.

## Defects corrected while adding tests

- Fixed the currency formatter using an undefined variable.
- Corrected Carbon parsing to use the imported Carbon class rather than relying
  on a host application's global class alias.
- Completed the unfinished music interval/chord helper and added validation.
- Corrected fiscal quarter calculation for financial years that cross calendar
  years.
- Fixed syntax errors in two request classes, three notification classes and
  two controllers; the URL controller/model now resolve through NINA's PSR-4
  namespace.

## Verification

All 881 PHP files outside the bundled `images/vendor` assets passed PHP syntax
checks, the changed JavaScript passed `node --check`, and the Composer and
PHPUnit configuration files passed JSON/XML parsing. The PHPUnit suite itself
could not be executed in this environment because Composer and the PDO SQLite
extension are not installed. The GitHub Actions workflow runs it in a suitable
PHP environment.


## Deployment SSH and rollback fix

- Composer child processes now receive the same `GIT_SSH_COMMAND` identity, known-hosts file and strict host-key checking used by NINA's Git library.
- Git URL rewrite environment settings redirect legacy `git@bitbucket.org:` and `ssh://git@bitbucket.org/` URLs to `git@ssh.bitbucket.org:` without editing the host application's Composer files.
- Empty `COMPOSER_BINARY` configuration now falls back to `composer`; invalid empty process commands are rejected with a useful error.
- Rollback verifies Composer file restoration and records which rollback stage failed.
- Added isolated unit tests for Composer's SSH environment and missing-key handling.


## Deployment follow-up

- Added a narrowly scoped Git `safe.directory` exception to the environment passed to Composer, covering the NINA checkout under the host application's `vendor` directory without changing global Git configuration.
- Kept the Bitbucket SSH identity and legacy-host URL rewrites for Composer's Git subprocesses.
- Added PHP CLI executable resolution for Artisan subprocesses, falling back to the executable found on `PATH` when the PHP runtime does not expose a usable `PHP_BINARY`. This also prevents rollback cache-clearing from attempting to launch an empty command.
- Extended Git environment tests to assert the scoped safe-directory configuration.

## Composer-installed NINA command runner

- Added `bin/nina` and registered it through Composer's `bin` configuration, so consuming applications receive `vendor/bin/nina` automatically.
- The runner locates the Laravel application, forwards Artisan arguments and exit status, and runs under the configured service account (`NINA_CLI_USER`, default `_www`). It supports overrides for the project root, HOME and Composer home.
- Documented installation and use in the package README. No Composer lifecycle hook or automatic privileged command was added.
- Hardened SSH-key resolution by preferring an explicitly exported `NINA_GIT_SSH_KEY`, clearing PHP's filesystem stat cache before checking it, and reporting whether the file or readability check failed.


## Shared Vite asset bundles

- NINA's default frontend and admin layouts now load the generated `resources/js/app.js` and `resources/js/nina-admin.js` entries.
- The shared `nina-config` build combines NINA's app/admin JavaScript and Sass with each host site's matching assets, and Laravel's `@vite` directive emits the associated CSS automatically.
- `frontend.scss` is now an additive stylesheet; the shared app bundle includes `app.scss` separately, avoiding a duplicate copy of the base NINA styles.


## NINA 2

A major clean-up of security, data handling, migrations, the upgrader and the frontend. See
[UPGRADING.md](UPGRADING.md) for how to move a site across, and what behaves differently.

`bin/nina-upgrade --apply` now does the whole upgrade, and `php artisan migrate:data` is back.

Added browsable documentation in `docs/site`, `bin/nina-new`, and the `nina:doctor`, `nina:component`,
`nina:view` and `nina:docs` commands.

Short links now work, with an admin screen at `/admin/url`. The default menu shows login and account
links, order and payment actions report success, and modals only render once on a page.

Payments can only be charged once, and refunded once after being charged. The order list works, and
admin addresses for screens that do not exist yet go to the list rather than failing.


## Selling products

The `commerce` component now sells things: a basket for guests and users, with several options on each line, a
checkout paid through Stripe in a choice of currencies, orders, refunds, stock, vouchers, delivery, VAT and emails. The admin area has a page of sales, popularity and stock.
Delivery can depend on the country. See `docs/source/shop.md`,
then `commerce.md` and `shop-recipes.md` beside it, whose code is run by `GuideTest`.

Run `php artisan migrate` after updating. On a site with `billing`, add the new events to Stripe's webhook.

Corrected along the way:

- Costs can have pence. They were whole numbers, so MySQL rounded them
- An option type's values are saved. They were on its form, and ignored
- VAT rates, currencies, option types and attribute types can be edited. They were always refused
- Saving a product's options no longer fails on a site without `commerce`
- Unrelated products' options, attributes and values can no longer be moved by changing an ID in a form
- The dashboard works on a site with `commerce` and not `help`
- Orders and payments open with the newest first

## Adding to the admin area

`nina.json` can now add pages and charts, and fields to more records, which are checked when saved. Orders can have
fields, which the checkout can ask for. NINA's own admin pages can no longer be replaced by a site. See
`docs/source/nina-json.md`, whose examples are run by `SiteFileTest`.

## The admin area's design

The admin area has a new layout, with light and dark themes, and works on a telephone. It replaces SB Admin, of which two
versions had been mixed together, along with a second copy of Bootstrap. See `docs/source/admin.md`. Run `./compile` in each
site for it.


## A Vue admin area

The whole admin area has a new layout, and its pages are Vue ones through Inertia. Only the pages a site adds with a view of its own
are still Blade, inside the same navigation. See `docs/source/admin.md`, which has how to add a kind of record.

After updating, run `composer update`, `php artisan migrate`, update `nina-config`, and then `./compile`. The admin area does not work
without all four.

The dashboard is made of widgets, which each person can choose from a library. The new `visits` component records visitors by page,
how they arrived, search terms and more for it. A component that is off is not shown or looked for anywhere in the admin area.

Tables no longer use DataTables. `datatables.net` and its plugins, `dropzone` and `yajra/laravel-datatables-oracle` have gone, so a site
that uses one in its own code needs to add it to its own packages.

Removed: `Admin\Controller` and `Admin\NestedController`, for `Admin\ResourceController` and `Admin\NestedResourceController`;
`Library\Menu`; `Models\TempImage`; `Library\Image::save`; everything in `Helpers\Chart` but `change`; every admin `list` and `data`
route, and those for parts of forms, such as `admin.tag.edit`.

Also changed: the dashboard no longer has a form for a quick post, and media is renamed under Media rather than from the records
that use it. Everyone can change their own details at `/admin/profile`.

Where people come back from, such as Stripe, is in `nina.visits.returning-from`, so that it is not counted as a referrer.

Corrected along the way:

- Adding a tag that did not exist failed, on every kind of record
- Saving a tag or a publish date failed on a site without products or articles, as their tables do not exist
- Authors could find users, with their email addresses, through the search
- A user's last category could not be removed, and nor could a form's last blacklisted word
- Saving a user's address could leave an empty delivery address behind
- The images of a product's options were uploaded and never saved
- A field of a form could not be saved without a placeholder
- An invitation was only emailed by pressing Resend. Its form now asks
- The image modifier sent back the first image and stopped, whatever was asked for
- Links can be put in order, which the site already followed
- An administrator could send an invitation for a level above their own, or change or resend one
- An invitation with no expiry date broke any page that showed it. It now counts as expired
