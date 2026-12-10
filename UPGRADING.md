# Upgrading a site to Nina 2

Allow about 15 minutes for a typical site. Do the first upgrade of each site from a shell,
not the admin page: the release page on an older site runs the old upgrade code, which does
not know about steps 3 to 5.

## Steps

**1. Back up the database**, and commit or stash anything in progress.

**2. Update the package**

```bash
composer update mrjohnmain/nina --with-dependencies
```

Composer's `migrate` hook is safe here. The new migrations leave a database on the old
history alone until step 4.

**3. Prepare the site's code**

```bash
vendor/bin/nina-upgrade            # Reports what needs attention, changing nothing
vendor/bin/nina-upgrade --apply    # Also makes the changes that are safe to automate
```

Each message says what to do. Work through them before going further.

**4. Move the database to the new migrations**

```bash
php artisan nina:adopt-migrations --dry-run
php artisan nina:adopt-migrations
```

This runs any old migrations the site missed, records the database as being on the new
baseline and deletes the copies Nina published into `database/migrations`. The site's own
migrations are left alone. It is safe to run more than once. Commit the deleted files.

**5. Bring everything up to date**

```bash
php artisan migrate --force
php artisan cache:run         # Corrects category counts and which records guests can see
php artisan optimize:clear
./compile
```

**6. Check the site**

- Run `SELECT id, level, email FROM users WHERE password IS NULL`. Until this release, a guest
  who knew the ID and email address of one of these accounts could claim it. Decide whether
  each should exist.
- Look for an admin account with the password `qwerty`, which old installs created.
- Log in, log out, open an admin page with an editor and save something.
- `tests/browser/smoke.mjs` does much of this in a real browser, if you have Playwright.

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
| Public pages no longer load DataTables, and pages load FullCalendar and TinyMCE on demand | See what `nina-upgrade` reports |
| Each component's tables are only created on sites using it. Turning one on later needs `php artisan migrate` | None |
| Passport, Socialite, Pheanstalk, Browsershot, Disqus, the Google API client and DBAL are not installed | `composer require` them in the site |
| PHP 8.4 is the minimum | None |
| The `Collatoral` classes are now `Collateral` | `nina-upgrade --apply` handles it |

## What you may want to turn on

| Setting | What it does |
| --- | --- |
| `NINA_UPGRADE_RUNNER=scheduled` | Runs upgrades from the deployment account's crontab, so the web server's account needs no write access to `vendor` and no deploy key. **Recommended.** See the README |
| `NINA_CSP=report-only`, then `enforce` | Sends a Content Security Policy. `nina-upgrade` lists the scripts in a site's own views that need a nonce first |
| `nina.routes.only-enabled-components` | Stops registering routes for components that are off, so their wildcard URLs cannot catch a site's own. Check for links to them first, and guard those with `Route::has()` |
| `nina.registration.mode` set to `open` | Lets anyone register. Add `nina.registration.captcha` and `nina.auth.email-verification` with it |
| `nina.log.retention-days` | How long to keep logs. Schedule `php artisan nina:prune-logs` too, and match your privacy policy |
| `NINA_TEST_MYSQL_DATABASE` | Runs Nina's own tests on MySQL. See `TESTING.md` |

## New sites

```bash
php artisan migrate
php artisan nina:install you@example.com
```

`nina:install` adds default data and the first administrator, and shows their password once.

## If it goes wrong

Restore the code with `git checkout composer.lock database/migrations && composer install`, and
then restore the database backup. Before step 4 nothing in the database has changed. After it,
the schema only differs by the new indexes and any old migrations the site had missed, but the
`migrations` table no longer matches the old code, which is why the backup is the way back.

To stop on an interrupted upgrade from the admin page, run `php artisan nina:upgrade --recover`.
