# Command line

## Creating and upgrading sites

These run from a shared NINA checkout, as the site may not exist or work yet.

### nina-new

Creates a site. See [Getting started](getting-started.html).

```bash
php ../nina/bin/nina-new mysite --components=page,post --admin=you@example.com
```

### nina-upgrade

Moves an existing site to this version of NINA. See [Upgrading a site](upgrading.html).

```bash
php ../nina/bin/nina-upgrade            # Shows what would happen, changing nothing
php ../nina/bin/nina-upgrade --apply    # Does all of it
```

### nina

Runs an Artisan command as the site's service account, first repairing shared permissions. Use it
where the shell and the web server are different accounts. See [Operations](operations.html).

```bash
vendor/bin/nina nina:version-cache
```

## Setting up

### nina:install

Runs the migrations and NINA's data migrations, and creates the first administrator at the top
level. Their password is shown once.

```bash
php artisan nina:install you@example.com --name="Your Name"
```

### nina:doctor

Checks the site, and says how to fix anything wrong. It fails if it finds a problem, and warnings
do not fail it.

```bash
php artisan nina:doctor
```

| It checks | For |
| --- | --- |
| The application | PHP version, `APP_KEY`, and in production `APP_DEBUG`, `APP_URL` and mail |
| Files | Writable directories, compiled views another account owns, built assets, `bootstrap/app.php`, mistakes in `nina.json`, and copies of admin views, which are ignored |
| The database | That it connects, pending migrations, the old migration history, pending data migrations |
| Accounts | Staff with the password `qwerty`, and whether there is an administrator |
| Components | Stripe's settings for `billing` and `commerce`, products to sell, the jobs table for background tasks, captcha keys |

### nina:component

Lists the components, or turns one on or off by changing `.env`. Turning one on also creates its
tables. Turning one off leaves its tables and data alone.

```bash
php artisan nina:component
php artisan nina:component gallery --enable
php artisan nina:component gallery --disable
```

If `config/nina.php` also sets the component, that wins over `.env`, and the command warns you.

### nina:view

Copies one of NINA's views into the site, where it replaces NINA's own. The admin area's cannot be copied. See
[Templates and views](templates.html).

```bash
php artisan nina:view --list=post        # Find a view
php artisan nina:view --list=.           # List all of them
php artisan nina:view post.show          # Copy it to resources/views/vendor/nina/post/show.blade.php
php artisan nina:view post.show --force  # Replace the site's copy
```

### nina:docs

Shows these pages.

```bash
php artisan nina:docs
php artisan nina:docs --port=9000
php artisan nina:docs --path
```

## Database

### migrate:data

Runs data migrations, which add rows rather than change the schema. It covers `database/data`,
`database/migrations/data` and NINA's own. Each runs once, and is recorded in the `migrations`
table. A site's file replaces one of NINA's of the same name.

```bash
php artisan migrate:data
php artisan migrate:data --status    # List what has not run, running nothing
php artisan migrate:data --pretend   # Show the SQL
php artisan migrate:data --force     # Run in production
```

It refuses to run anything that creates an account with the password `qwerty`.

### nina:adopt-migrations

Moves a database built from NINA's old published migrations onto the baseline, and deletes the old
copies. `nina-upgrade` runs this for you, and it is safe to repeat.

```bash
php artisan nina:adopt-migrations --dry-run
php artisan nina:adopt-migrations
```

## Content

| Command | What it does |
| --- | --- |
| `php artisan cache:run` | Recalculates category counts, tags, publish dates and which records guests can see |
| `php artisan sitemap:generate` | Generates the sitemap |
| `php artisan youtube:sync` | Copies a YouTube channel's new videos across. `--all` includes unchanged ones, and `--post` also creates posts |

## Maintenance

NINA's console kernel schedules `nina:prune-logs` and `queue:prune-failed` daily, and
`nina:prune-tasks` hourly, and on a site with `commerce`, `nina:reconcile-orders` every ten minutes. So add Laravel's `schedule:run` to the crontab.

| Command | What it does |
| --- | --- |
| `php artisan nina:prune-logs` | Deletes log rows older than `nina.log.retention-days`. `--days=N` overrides it |
| `php artisan nina:reconcile-orders` | Asks Stripe about orders that should have finished, settling those paid for and returning the stock of the rest. Also clears baskets guests left a month ago |
| `php artisan nina:prune-tasks` | Removes background task results nobody collected, and work a crashed worker abandoned |
| `php artisan nina:test-email` | Sends a test email to whoever is notified, or to an address given after it, to check the site can send them |

## Releases

### nina:upgrade

Upgrades the package to a tagged release. See [Operations](operations.html).

```bash
php artisan nina:upgrade 1.2.3
php artisan nina:upgrade --pending    # Run what the admin page requested
php artisan nina:upgrade --recover    # Restore the previous version after an interrupted upgrade
```

### nina:version-cache

Refreshes the installed version and available releases shown on the release page.

```bash
php artisan nina:version-cache
```

## Building assets

| Command | What it does |
| --- | --- |
| `./compile` | Syncs the npm lockfile, runs `npm ci` and builds |
| `./publish` | The same. Nothing else is published, as a site inherits config and translations |
| `npm run build` | Builds, without touching dependencies |
| `npm run dev` | Runs Vite's development server |
| `npm run watch` | Rebuilds as files change |
