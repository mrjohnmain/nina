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

## Calendar and timer widgets

`Widget::calendar('events')` embeds a calendar from the admin area, and `Widget::calendar('id@group.calendar.google.com')`
any public Google calendar, with `GOOGLE_CALENDAR_API_KEY`. `Widget::timer()` embeds timers that are started and stopped,
kept in the browser's local storage. See `docs/source/forms-widgets.md`.

Calendars fetch only the weeks being looked at, from the new `calendar.events` route, rather than every appointment on
every page load, and show a list on phones. Every calendar page, the list and the widget share one partial,
`common/embed/calendar`, drawn by `calendar.js` without inline scripts, so several can share a page.

Corrected along the way:

- Appointments set to repeat weekly or monthly only ever showed once
- Visitors were refused an appointment's own page, which every event in the calendar linked to
- An appointment list showed inactive appointments, and its title was blank
- An appointment could end before it started, and a Google calendar could be saved without its ID
- Two calendars on one page drew into the same place, and each Google calendar added click handlers to the whole page
- An inactive form could still be embedded and still took submissions
- The widget route was only there with the `form` component, so the QR generator needed it
- A widget type from the URL reached the autoloader unchecked. It must now be a plain name and a `Widget`
- The QR generator's result showed in every QR widget on the page, as HTML

## More widgets

Ten more widgets, listed in `docs/source/forms-widgets.md`: `booking`, `countdown`, `newsletter`, `poll`,
`opening-hours`, `map`, `feed`, `dice`, `checklist` and `notes`, beside `calendar` and `timer`. Each widget's
script only loads on pages that have it.

- Appointments can take bookings, with a number of places at each time. Run `php artisan migrate` on a site
  with `calendar`
- The new `newsletter` component keeps sign-ups, confirmed by email, with a download for a mailing service
- The new `poll` component has one-question polls, one vote for each browser
- `nina.widgets` holds the new settings, and `nina.widgets.captcha` asks for a captcha on bookings and sign-ups
- Admin forms' notes keep their line breaks

Corrected along the way:

- A widget's message was shown as HTML, so a booking made in someone's name could have run a script
- Under an enforced Content Security Policy, Google calendars could not fetch their events
- A widget's `process()` could not return JSON or a redirect, only a plain response
- The `form` widget needs the `form` component again, as its route had moved out of it
- Moving an appointment moves its bookings with it, and tells the people who booked
- Calendars show times in the site's time zone, wherever the visitor is
- Two of the same timer, checklist or notes on one page keep in step, rather than overwriting each other
- Opening hours count ranges that meet as one, so say when it really closes
- A refused poll vote shows its reason, rather than the page it was sent back to
- The appointment list leaves out appointments that have finished
- Booking emails are matched whatever their case, and so are addresses when an account is closed
- Newsletter downloads cannot carry spreadsheet formulas
- Deleting an appointment or its calendar cancels the bookings still to come, and tells the people who booked
- `Widget::countdown()` given nothing lets visitors make their own countdowns, for a length of time or until a moment
- `Widget::notes()` holds many notes to create, edit and delete, and keeps a note typed in the first version
- Widgets can take options, such as `Widget::dice('2d6', ['choose' => false])` for dice that are only rolled

- `common/embed/link` closes its own tags, where a stray `</div>` closed whatever held it
- Visitors' countdowns can also count up from zero, as a work timer
- Every widget is styled as a small app, with a title bar, its own surface and shared parts, themed by `--nina-app-*` variables
- Visitors' countdowns are called Timers, counting up by default, and the first timer widget is the Time tracker
- Dice are added by clicking them, thrown across the page, drawn in their real shapes, and a D100 is two percentile dice
- Each time a widget is shown and used is logged with its page, at `/admin/widget-usage`, keeping nothing about who, and pruned with the other logs
- Widgets bring NINA's scripts and styles with them, so need nothing in a page's layout, and start by themselves when added later
- Widget usage is kept in the `log_widgets` table, as `Models\LogWidget`
- Notes typed in while another tab deletes them are kept, and say when the browser has no room to save
- Widget forms with buttons, such as booking and the QR generator, can no longer be sent twice by a double click
- Deleting an appointment or calendar from its list also warns of the bookings that will be cancelled
- Every table but a pivot has `created_at` and `updated_at`, so `failed_jobs` gains both, and `log_visits`, `password_resets` and `usage_events` gain `updated_at`. Migrations use `timestamps()` and `softDeletes()`
- Indexes for what is looked up, sorted and pruned by: logs, form responses, orders, payments, newsletter subscribers and polls by when, a calendar's appointments by when they start, voucher codes, and order items' combinations. Run `php artisan migrate`

