# Upgrading a site to NINA 2

One command does it, from the root of the site. Run it from the shared checkout, not from the
site's `vendor`, as that may be an older version or not work at all.

```bash
php ../nina/bin/nina-upgrade            # Shows what would happen, changing nothing
php ../nina/bin/nina-upgrade --apply    # Does all of it
```

It is safe to run again, including after fixing whatever stopped it. Use `--path=DIR` for a
site elsewhere, `--code-only` to change only the site's files and `--no-db-backup` where a
backup is not possible.

## What it does

1. **Checks** PHP 8.4, Node 22.12, Composer and npm, before changing anything.
2. **Saves your work.** Every file, including uncommitted and untracked ones, goes to the Git
   ref `refs/backup/nina-upgrade-<time>`. The database goes to
   `storage/app/nina-upgrade/<time>.sql`. It stops if the database cannot be saved.
3. **Sets up `nina-config`**: adds or updates the submodule, links `composer.json`,
   `package.json`, `vite.config.js`, `compile` and `publish` to it, adds them to `.gitignore`
   and removes old links to `cu` and `release`. A `composer.json` needing extra packages is kept, and npm packages being
   dropped are listed.
4. **Installs NINA** with Composer, with scripts off so that nothing migrates too early.
5. **Changes the site's code**:
   - Renames `Collatoral` to `Collateral`.
   - Removes Webpack's `~` from stylesheet imports, and any import of a package nothing installs.
   - Replaces `asset('css/app.css')` and similar tags with `@vite`.
   - Deletes each file NINA now supplies, only if it matches a known stock copy and nothing kept
     refers to it. Anything else is kept and listed.
   - Replaces `bootstrap/app.php` with the one line below, if it holds nothing of the site's own.
   - Clears `bootstrap/cache`, which would otherwise still name what was deleted.
6. **Compares the settings** that matter before and after, and lists any that changed.
7. **Updates the database**: `nina:adopt-migrations`, `migrate`, `cache:run` and
   `optimize:clear`. `migrate:data` only runs on a database with no users, as rows may already
   exist elsewhere. On any other, what it would run is listed for you to check.
8. **Builds** with `./compile`.
9. **Checks the site**: `/`, `/health` and the routes, and looks for accounts with the password
   `qwerty` or with no password.

It ends with a list of what only you can decide. Commit the result once you are happy with it.

## Data migrations

`php artisan migrate:data` runs everything in `database/data` and `database/migrations/data`, as
well as NINA's own, and `--status` lists what has not run. Each runs once, and a site's file
replaces one of NINA's of the same name. It
refuses to run anything creating an account with the password `qwerty`, so use
`php artisan nina:install you@example.com` to create an administrator.

## After upgrading

Log in, log out, open an admin page with an editor and save something. `tests/browser/smoke.mjs`
does much of this in a real browser, if you have Playwright.

## What behaves differently

| Change | If you need the old behaviour |
| --- | --- |
| First-password links are signed and last 7 days, so links already sent stop working | People can use the forgotten password page. Change `nina.auth.password-link-days` for a longer life |
| Rich text loses scripts and event handlers when saved. Content already stored stays as it is until next saved | Set `nina.content.sanitise` to `false` |
| Changing your own email or password needs your current password | Replace the `Profile` request's rule in a site controller |
| Logout and other actions that change something are POST only | None: use class `post-link`, or a form |
| Requests for any host other than the `APP_URL` domain and its subdomains are refused outside local | List others in `nina.security.trusted-hosts` |
| Deactivated users are logged out on their next request | None |
| Request logging only runs with the `log` component on | Set `COMPONENT_LOG=true` |
| Records with no publish date count as live, so now appear in listings as well as at their own address | Change `scopeLive` in `Traits/Collateral.php` to treat `published_at` as required |
| A record in any registered category is hidden from guests, even if it is also in a public one | Change `isRegisteredOnly` in `Traits/Categorisable.php` |
| A site's `config/nina.php` now gains every default it omits, so a component named in `.env` but missing from that file starts working | Remove the setting from `.env` |
| Public pages no longer load DataTables, and pages load FullCalendar and TinyMCE on demand | See what `nina-upgrade` lists |
| Bootstrap 4 names such as `form-group`, `close`, `sr-only` and `input-group-append` are no longer styled | Use Bootstrap 5's. `nina-upgrade` lists them |
| Rich text no longer gains a line break for each line of its HTML, which broke up tables and added space | None |
| Images are sent as ordinary responses, and a cached size is only sent while its record can still be seen | None |
| NINA's order page adds its meta tags to the `assets` section, so a site layout's `head` section is no longer replaced on it | None |
| Product listings and category listings follow `nina.display.{type}.pagination`, which they ignored before, so a site's `per-page` and `order` there now apply | Remove them from the site's `config/nina.php` |
| The basket and checkout summary show each product's picture | Replace `basket.item` or `checkout.summary` in the site |
| The login and password pages are one narrow card like the register page, with labels above the fields and no Information panel beside them. Their classes are `auth-page` and, for example, `login-page`, in place of `auth-container` and `login-container` | Replace the `auth` views in the site, or restyle them by the new classes |
| Each component's tables are only created on sites using it. Turning one on later needs `php artisan migrate` | None |
| Passport, Socialite, Pheanstalk, Browsershot, Disqus, the Google API client and DBAL are not installed | `composer require` them in the site |
| PHP 8.4 is the minimum | None |
| The `Collatoral` classes are now `Collateral` | `nina-upgrade` handles it |
| Translation keys in NINA's views are now `nina::tooltip.*`, rather than the site's `tooltip.*` | Publish `resources/lang/vendor/nina` to change them |
| NINA's `routes/api.php` and its `/api/user` route are gone, as the guard it needed no longer exists | Add the route to the site if it is used |
| Costs are decimals, so `cost` is a string such as `12.50` rather than a whole number | Cast it with `(float)` |
| `/basket/{id}` and `/basket/{basket}/item` are gone, as they never worked. See the commerce guide for what replaces them | None |
| `user.address.*` routes are gone, as they never worked. Addresses are on the profile form | None |
| Exchange rates have six decimal places, and a currency needs a code to be sold in | Edit it at `/admin/currency` |
| `product_option_id` has gone from basket and order items, which have an `options` relation | Use `$item->options` |
| NINA's product pages are in a Bootstrap `container` | Replace `product/show` or `product/index` in the site |
| `Product::featured()` and `Product::popular()` leave out products that are not published yet, or that the visitor cannot see | Query the model |
| The admin area's layout is new, and its `sidebar`, `topbar` and `sb-` classes are gone. `sidebar-actions` is now beside a page's title | Check any admin pages of your own |
| A site's copies of admin views are ignored, and `nina:view` will not make them | Add to the admin area through `nina.json` |
| The menu's basket link also shows for guests, on a site with `commerce` | Replace `common/menu` in the site |
| `/health` belongs to NINA, and a site's own route of that name wins | None |
| Calendar pages draw calendars from `data-nina-calendar` with `calendar.js`, rather than inline scripts, and `common/embed/calendar/google` and `simple` are gone | Replace `calendar/show` in the site |
| Appointment pages are open to everyone while the appointment and its calendar are active, and an inactive calendar is not found rather than forbidden, except to its owner and administrators | Replace `calendar/appointment/show` in the site |
| `Widget::form()` draws nothing for an inactive form | Make the form active |
| `simplesoftwareio/simple-qrcode` is abandoned and no longer installed. NINA draws codes with `bacon/bacon-qr-code`, and they look the same | Change any code of your own that uses the `QrCode` facade |
| Unhandled exceptions are emailed to `ADMIN_EMAIL`, except on local sites. Nothing is sent until it is set | Set `NINA_ERROR_EMAILS=false` |
| The `password_resets` table is now `password_reset_tokens`, as Laravel expects, and `php artisan migrate` renames it. A `config/auth.php` still naming the old table is read as the new one | Point any code of your own that queries the table at its new name |

## A site with a customised bootstrap/app.php

`bootstrap/app.php` is left alone if the site has changed it, as a site's `Application::configure()`
can hold anything. Move what it holds, then replace it with:

```php
<?php

return \MrJohnMain\Nina\Foundation\Site::create(dirname(__DIR__));
```

| What it held | Where it goes |
| --- | --- |
| CSRF exceptions | `nina.security.csrf-except` |
| Trusted proxies | `nina.security.trusted-proxies` |
| Middleware aliases, or scheduled commands with `callAfterResolving(Schedule::class, ...)` | The site's `AppServiceProvider` |
| Other providers | Register them from the site's `AppServiceProvider` |

Files kept because the site changed them work as before, since `Site::create` uses the site's own
class wherever one exists. `config/nina.php` only needs what the site changes, as it inherits the
rest.

## Features to configure, rather than write

| Feature | How |
| --- | --- |
| Open registration | `nina.registration.mode`, with `captcha` and `redirect` |
| Email confirmation | Have `App\User` implement `MustVerifyEmail`, and set `nina.auth.email-verification`. An address changing needs confirming again automatically |
| Closing accounts | `account` component. Set `nina.account.erase-tables`, and override `beforeClosing()` on `App\User` for anything more |
| Plans and allowances | `nina.plans`, with `limit()`, `hasAllowance()` and `reserveUsage()` on the user |
| Selling products | `commerce` component, with Stripe's settings. Replaces any checkout the site wrote itself |
| Paid plans | `billing` component, with Stripe's settings. `pricing/index` and `account/show` views in the site replace the plain defaults |
| Slow work | `RunsBackgroundTasks` in a controller, and a class listed in `nina.tasks.handlers`. Set `NINA_TASK_CONNECTION=background` and run a queue worker |
| A guide | `guide` component, with pages in `nina.guide.pages` and views in `resources/views/guide` |
| Health checks | `/health` is always there. Add to it with `Health::check()` |
| A page layout | `@extends('nina::layouts.app')`, with a `head` section for fonts. It uses `common/menu` and `common/footer` from the site if they exist |

## What you may want to turn on

| Setting | What it does |
| --- | --- |
| `NINA_UPGRADE_RUNNER=scheduled` | Runs upgrades from the deployment account's crontab, so the web server's account needs no write access to `vendor` and no deploy key. **Recommended.** See the README |
| `NINA_CSP=report-only`, then `enforce` | Sends a Content Security Policy. `nina-upgrade` lists the scripts in a site's own views that need a nonce first |
| `nina.routes.only-enabled-components` | Stops registering routes for components that are off, so their wildcard URLs cannot catch a site's own. Check for links to them first, and guard those with `Route::has()` |
| `nina.registration.mode` set to `open` | Lets anyone register. Add `nina.registration.captcha` and `nina.auth.email-verification` with it |
| `nina.log.retention-days` | How long to keep logs. Schedule `php artisan nina:prune-logs` too, and match your privacy policy |
| `NINA_TEST_MYSQL_DATABASE` | Runs NINA's own tests on MySQL. See `TESTING.md` |

## New sites

```bash
php artisan migrate
php artisan nina:install you@example.com
```

`nina:install` adds default data and the first administrator, and shows their password once.

## If it goes wrong

Restore the files from the ref the script printed, reinstall, and restore the database:

```bash
git checkout refs/backup/nina-upgrade-<time> -- .
composer install --no-scripts
mysql your_database < storage/app/nina-upgrade/<time>.sql
```

Files added by the upgrade stay until removed, and `git status` shows them.

To stop on an interrupted upgrade from the admin page, run `php artisan nina:upgrade --recover`.


## Refreshing NINA's queue configuration

`nina-upgrade --apply` publishes `config/queue.php` if the site does not have one. It does not
overwrite an existing file. To deliberately replace the site's copy with the current NINA version,
run `nina-upgrade --apply --republish-queue`, or run `php artisan vendor:publish --tag=nina-queue --force`
from the site root. Review any site-specific queue changes before republishing.
