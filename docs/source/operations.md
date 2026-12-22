# Operations

## Deploying

Each release of a site:

```bash
git pull
git submodule update --init
composer install --no-dev --no-scripts
php artisan package:discover
php artisan migrate --force
php artisan migrate:data --force
php artisan cache:run
php artisan optimize
./compile
php artisan nina:doctor
```

Check `migrate:data --status` first on a database that has not recorded its data migrations.

## The crontab

```cron
* * * * * cd /path/to/site && php artisan schedule:run >> /dev/null 2>&1
```

NINA's kernel schedules these, and a site adds its own from its
[provider](extending.html):

| Command | When |
| --- | --- |
| `nina:prune-logs` | Daily |
| `nina:prune-tasks` | Hourly |
| `nina:reconcile-orders` | Every ten minutes, on a site with `commerce` |
| `queue:prune-failed` | Daily, keeping 30 days |

## Health checks

`GET /health` returns JSON, with a 200 if everything passes and a 503 if not. It sits outside the `web`
group, so it answers without a session, and is rate limited. It checks the database, and a site adds
its own:

```php
\MrJohnMain\Nina\Library\Health::check('engine', fn() => app(Engine::class)->check(), 60);
```

A check passes unless it throws. The last argument caches the result for that many seconds.

## Installing new releases

The release page at `/admin/version/release` only records a request. The work is done by
`php artisan nina:upgrade`, so that it can outlast a web request. It:

1. takes a lock, so that only one upgrade can run at a time
2. refuses a symlinked development checkout
3. backs up the package and Composer files
4. enters maintenance mode, and installs the release
5. runs migrations, and compiles the assets
6. leaves maintenance mode, whether or not everything worked

If Composer fails, the previous version is restored. If the job is killed, restore it with
`php artisan nina:upgrade --recover`.

### Who runs it

| `NINA_UPGRADE_RUNNER` | What happens |
| --- | --- |
| `detached` | The default. The web request starts the job, so its account needs write access to `vendor` and the deploy key |
| `scheduled` | **Recommended.** The deployment account's crontab runs it, so the web account needs neither |

```cron
* * * * * cd /path/to/site && php artisan nina:upgrade --pending >> /dev/null 2>&1
```

A request nobody picks up within an hour expires.

## Two accounts

Where the shell and the web server are different accounts, files either one creates can block the
other. `vendor/bin/nina` runs a command as the service account, after repairing shared permissions on
the directories Composer, Laravel and the compiler use.

```bash
NINA_CLI_USER=_www NINA_SHARED_GROUP=staff vendor/bin/nina nina:version-cache
```

| Variable | What it does | Default |
| --- | --- | --- |
| `NINA_CLI_USER` | The web server's account | The invoking account |
| `NINA_SHARED_GROUP` | A group both are in | A shared group it finds |
| `NINA_PROJECT_DIR` | The site, if it cannot be detected | Detected |
| `NINA_CLI_HOME` | Home directory for the command | `/tmp` |
| `NINA_COMPOSER_HOME` | Composer's home | `storage/app/composer` |
| `NINA_FIX_OWNERSHIP` | `0` skips the permission repair | On |

In your own shell, `umask 0002` keeps new files writable by the group.

## Error emails

Set `ADMIN_EMAIL`, and unhandled exceptions are emailed there, from web requests, commands and queued
jobs alike. Anything Laravel does not report, such as a missing page or a failed validation, is left out.
It is off where `APP_ENV` is `local` or `testing`; `NINA_ERROR_EMAILS` turns it on or off anywhere.

The same error is sent once a day, however often it happens, and the next email says how many times it
did. No more than 20 are sent in an hour. Change these with `nina.errors.repeat-minutes` and
`max-per-hour`. The counts are kept in files under `storage/framework/cache`, apart for each account that PHP runs as,
so each server and account counts for itself. `nina.errors.cache` names a cache store to use instead.

The email has the message, where it was thrown, the route and the signed-in user's ID. It leaves out
function arguments and the values bound to queries, but an exception's own message can still hold
personal data.

## Logs

Requests are logged only with the `log` component on, for routes with the `log` middleware. View them
at `/admin/log/access`. Application errors go to Laravel's log, as usual.

## Testing NINA

```bash
composer install
composer test
NINA_TEST_MYSQL_DATABASE=nina_test NINA_TEST_MYSQL_USERNAME=root vendor/bin/phpunit
```

Without a MySQL database, tests that need one are skipped.
