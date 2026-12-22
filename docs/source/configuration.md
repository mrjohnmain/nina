# Configuration

## How it is layered

A site's settings come from, with the strongest first:

1. The site's `config/*.php`
2. For `nina.php` alone, NINA's defaults, merged in at every level
3. NINA's `config/site-defaults.php` fills individual settings that the site's config files do not define, then Laravel's own defaults

So `config/nina.php` holds only what a site changes, and gains new settings automatically:

```php
return [
    'registration' => ['mode' => 'open'],
];
```

Never publish NINA's whole config file, as the site would then stop looking simple and hide what it
really changes. NINA fills missing individual settings even when a site has its own Laravel config file;
settings explicitly defined by the site always win. All of the defaults are in the [configuration file](reference-config.html).

## The settings

### General

| Key | What it does | Default |
| --- | --- | --- |
| `short-name` | Name in the admin menu | `APP_SHORT_NAME`, then `APP_NAME` |
| `media-for-images` | Uses the media library for images | `false` |
| `date-format.post`, `.article`, `.product` | How dates display | `d/m/Y` |
| `sections.*` | The name of each section, in menus and titles | See the file |

### Components

| Key | What it does |
| --- | --- |
| `components.*` | Which [components](components.html) are on, from `COMPONENT_*` in `.env` |

### Authentication

| Key | What it does | Default |
| --- | --- | --- |
| `auth.home` | Where people go after logging in | `/` |
| `auth.password-link-days` | How long the first-password link lasts | `7` |
| `auth.email-verification` | Registers email confirmation routes | `false` |
| `registration.mode` | `invite` needs a token, and `open` lets anyone register | `invite` |
| `registration.captcha` | Asks for a captcha when registering, outside local | `false` |
| `registration.redirect` | Where people go after registering | `/` |
| `registration-token.expiry-days` | How long an invitation lasts | `7` |

### Security

| Key | What it does | Default |
| --- | --- | --- |
| `security.csp` | `off`, `report-only` or `enforce`, from `NINA_CSP` | `off` |
| `security.csp-additions` | Added to the default policy | `[]` |
| `security.trusted-hosts` | Patterns for hosts beyond `APP_URL` and its subdomains | `[]` |
| `security.trusted-proxies` | Addresses of load balancers | `[]` |
| `security.csrf-except` | Paths that cannot send a CSRF token | `[]` |
| `security.headers` | Headers on every response | See the file |
| `content.sanitise` | Removes scripts from rich text when saved | `true` |

### Plans and accounts

| Key | What it does |
| --- | --- |
| `plans.*` | Each plan's `name`, `price`, `limits` and, if paid, `stripe_price` |
| `billing.free-plan`, `billing.paid-plan` | Which plan is which |
| `billing.limit-overrides` | Limits an admin can change for one person, through a parameter |
| `commerce.*` | How a shop sells, in [Selling products](commerce.html) |
| `account.closed-message` | Shown after closing an account |
| `account.erase-tables` | A site's own tables to clear on closing, each with `user_id` |

### Background tasks

| Key | What it does | Default |
| --- | --- | --- |
| `tasks.connection` | `sync` works during the request, and `background` needs a worker | `sync` |
| `tasks.queue` | The queue | `background` |
| `tasks.priority-queue` | The queue for plans with `priority` | `background-priority` |
| `tasks.timeout` | Seconds a task can take | `300` |
| `tasks.handlers` | Each task type, and the class that does it | `[]` |

### Content and display

| Key | What it does |
| --- | --- |
| `display.post`, `.article`, `.product` | What listings and record pages show, and their order and page size |
| `page.templates` | [Page templates](templates.html) |
| `guide.pages` | [The site's guide](templates.html) |
| `feed.items` | How many records each feed lists |
| `head.locale`, `.image`, `.theme-colour` | Values for the social and theme tags |
| `youtube.api-key` | For `youtube:sync` |
| `calendar.google-api-key` | For Google calendars without a key of their own, and `Widget::calendar()` given a Google calendar ID |
| `calendar.max-range-days` | The longest span one request for a calendar's events may cover |
| `widgets.feed-items` | How many records `Widget::feed()` lists |
| `widgets.booking-places` | The most places one booking can take |
| `widgets.booking-dates` | How many times of a repeating appointment can be booked |
| `widgets.captcha` | Ask for a captcha on bookings and newsletter sign-ups |
| `widgets.assets` | The Vite entry the first widget on a page brings with it, or `false` |
| `widgets.log-usage` | Log each time a widget is shown and used, at `/admin/widget-usage`. `NINA_WIDGET_USAGE` |
| `widgets.usage-actions` | What a site's own widget scripts may report, by widget |

### Images and files

| Key | What it does | Default |
| --- | --- | --- |
| `image.dimensions` | The `large`, `preview` and `thumbnail` sizes | 1000, 600 and 100 pixels |
| `image.max-dimension` | The largest size a URL can request | `4000` |
| `image.new-sizes-per-minute` | New sizes one visitor can request | `300` |
| `image.background` | The padding colour | `#ffffff` |
| `path.*` | Where uploads are stored, under `files/` | See the file |
| `qr.*` | Defaults for QR codes | See the file |

### Running the site

| Key | What it does | Default |
| --- | --- | --- |
| `routes.only-enabled-components` | See [Routing](routing.html) | `false` |
| `log.retention-days` | How long to keep logs, where null is for ever | `null` |
| `log.tables` | A site's own log tables to prune | `[]` |
| `visits.retention-days` | How long to keep [visits](components.html#visits), where null is for ever | `760` |
| `visits.returning-from` | Sites that people are sent to and come back from, such as to pay | Stripe's, and where people log in with Google, Apple or Microsoft |
| `visits.except` | Addresses that are never recorded, which can have `*` in | The admin area, passwords and others that are not for visitors |
| `upgrade.runner` | `detached` or `scheduled`, from `NINA_UPGRADE_RUNNER` | `detached` |
| `upgrade.composer-binary` | From `COMPOSER_BINARY` | `composer` |
| `upgrade.ssh-key` | From `NINA_GIT_SSH_KEY` | `/etc/ssh/nina_bitbucket` |
| `errors.to` | Who is [emailed about errors](operations.html#error-emails), from `ADMIN_EMAIL` | Nobody |
| `errors.email` | Whether to email them, from `NINA_ERROR_EMAILS` | On, except locally and in tests |
| `errors.repeat-minutes` | How long before the same error is emailed again | `1440` |
| `errors.max-per-hour` | The most error emails in an hour | `20` |
| `errors.cache` | The cache store that counts them | Files of each account's own |

## Environment variables

| Variable | What it does |
| --- | --- |
| `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL` | Laravel's own. Requests are checked against `APP_URL` |
| `APP_SHORT_NAME` | `nina.short-name` |
| `ADMIN_EMAIL` | `nina.errors.to`, who is [emailed about errors](operations.html#error-emails) |
| `NINA_ERROR_EMAILS` | `nina.errors.email` |
| `COMPONENT_*` | One for each component |
| `DB_*`, `MAIL_*`, `CACHE_STORE`, `SESSION_DRIVER` | Laravel's own. `CACHE_DRIVER` and `MAIL_DRIVER` still work |
| `QUEUE_CONNECTION` | The default queue |
| `QUEUE_CONNECTION_CACHE`, `QUEUE_CONNECTION_NOTIFICATION`, `QUEUE_CONNECTION_RENDER` | Connections for recaching, notifications and rendering |
| `NINA_CSP` | `nina.security.csp` |
| `NINA_TASK_CONNECTION` | `nina.tasks.connection` |
| `NINA_UPGRADE_RUNNER`, `NINA_GIT_SSH_KEY`, `COMPOSER_BINARY` | How releases install |
| `NOCAPTCHA_SECRET`, `NOCAPTCHA_SITEKEY` | Captcha keys |
| `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET` | Paid plans and selling products |
| `COMMERCE_CURRENCY` | `nina.commerce.currency` |
| `YOUTUBE_API_KEY` | `nina.youtube.api-key` |
| `GOOGLE_CALENDAR_API_KEY` | `nina.calendar.google-api-key` |

## nina.json

Adds fields, permissions, pages and charts to the admin area. It has [a page of its own](nina-json.html).

## Settings stored in the database

Two more kinds of setting are edited in the admin area, by people, rather than in files. See
[Content](content.html).

| Library | Admin page | Holds |
| --- | --- | --- |
| `Setting::get('facebook')` | Settings | Technical values, such as `google-analytics`, `facebook`, `twitter`, `instagram`, `linkedin` and `tiktok` |
| `Information::get('site-name')` | Information | Facts about the site, such as `site-name` and `site-description` |

For queues, `QUEUE_CONNECTION_CACHE`, `QUEUE_CONNECTION_NOTIFICATION` and `QUEUE_CONNECTION_RENDER`
name Laravel queue **connections**. They do not name SQS queues. NINA supplies a shared
`config/queue.php` with `sqs-cache`, `sqs-notification` and `sqs-render` connections. It reads the
actual SQS queue names from `SQS_QUEUE_CACHE`, `SQS_QUEUE_NOTIFICATION` and `SQS_QUEUE_RENDER`.

The file is published to the site's `config/queue.php` when a new site is created and when
`nina-upgrade` runs. Existing files are not overwritten automatically, so site-specific changes
are safe. To deliberately republish NINA's current version over the site's copy, run:

```sh
php artisan vendor:publish --tag=nina-queue --force
```

You can also combine this with a full site update: `php ../nina/bin/nina-upgrade --apply
--republish-queue`. Without that explicit option, `nina-upgrade` publishes the file only when the
site does not already have one.

Set the connection selectors and queue names in each site's `.env`, for example:

```env
QUEUE_CONNECTION=sync
QUEUE_CONNECTION_CACHE=sqs-cache
QUEUE_CONNECTION_NOTIFICATION=sqs-notification
QUEUE_CONNECTION_RENDER=sqs-render

AWS_DEFAULT_REGION=eu-west-2
SQS_QUEUE_CACHE=cache
SQS_QUEUE_NOTIFICATION=notification
SQS_QUEUE_RENDER=render
```

The AWS access key and secret are optional when the server uses an IAM role. If credentials are
needed, Laravel reads `AWS_ACCESS_KEY_ID` and `AWS_SECRET_ACCESS_KEY`; `SQS_PREFIX` and
`SQS_SUFFIX` are also available for the SQS URL. Set a connection selector to `sync` on a site
that does not use that queue. The render connection is only a configuration hook; render jobs
must explicitly select it when they are dispatched.

