# Troubleshooting

Start with `php artisan nina:doctor`, which covers the most common problems.

## A page fails

### "touch(): Utime failed: Operation not permitted"

Blade cannot refresh a compiled view another account owns, usually after views change while the shell
and the web server are different accounts.

```bash
php artisan view:clear
```

### "Vite manifest not found"

The assets have not been built. Run `./compile`.

### /health fails from the shell, but works in a browser

A cache file belongs to the web server's account. It is not a problem with the site.

### "Class not found" after deleting a file

The autoloader or a cached provider list still names it.

```bash
composer dump-autoload
rm -f bootstrap/cache/*.php
```

### A component's pages redirect home

The component is off. Check `php artisan nina:component`. If `.env` says it is on, `config/nina.php` may
be overriding it, or the config may be cached, so run `php artisan config:clear`.

### Requests are refused for the wrong host

`APP_URL` does not match. Set it, or add the host to `nina.security.trusted-hosts`.

## The build fails

### "Can't find stylesheet to import"

Remove Webpack's `~` from the import. If the package is not in `nina-config/package.json`, either add
it there or remove the import. `nina-upgrade` does both.

### "Undefined variable" in a stylesheet

A stylesheet relies on another having been loaded first. Import it from that one, or name it with a
leading `_` so that it is treated as a partial.

### "Failed to resolve import" for one of NINA's files

Update `nina-config`, whose Vite config resolves imports from the site's `node_modules`, even with NINA
symlinked in. Then check the package is listed in `nina-config/package.json`.

### "Could not resolve" inside a library copied into resources/js

A pasted bundle, such as `masonry.pkgd.js`, can contain `require()` calls Vite tries to follow. Install
the package from npm instead, and import it.

## The database

### "Table already exists" from php artisan migrate

Old copies of NINA's migrations are in `database/migrations`, and run alongside the baseline:

```bash
php artisan nina:adopt-migrations
```

### A component's tables are missing

They are only created while it is on. Turn it on, then run `php artisan migrate`.

### migrate:data refuses to run

A file creates an account with a well-known password. Delete it, and use `nina:install`.

### Duplicate rows after migrate:data

Older databases may hold rows without having recorded the migrations that added them. Check
`php artisan migrate:data --status` first on an existing site, and add a matching row to the
`migrations` table for anything already present.

### Nothing has changed after editing .env

The config is cached. Run `php artisan config:clear`.

## Selling

### An order stays on "Awaiting payment" after being paid for

Stripe's webhook is not arriving. Look at its attempts in Stripe's dashboard: a 403 means
`STRIPE_WEBHOOK_SECRET` is wrong, and a 404 means neither `commerce` nor `billing` is on. Run
`php artisan nina:reconcile-orders` to settle the order meanwhile.

### The checkout says payments cannot be taken

`STRIPE_SECRET` or `STRIPE_WEBHOOK_SECRET` is not set. Run `php artisan nina:doctor`.

### A product has no price or button

The least it could cost is 0. Either give it a cost, or give a cost to every option of one type. If the site has its own `product/show` view,
add `@include('nina::common.embed.product.buy')` to it.

### A combination is sold out when its options are not

The product counts stock for each combination, and that one is at 0. Set it on the product's Options tab.

### A currency is not offered

It is inactive, or has no code or rate. See `/admin/currency`.

### Stock is lower than it should be

Someone is paying, and their stock is held until they finish or `nina.commerce.payment-minutes` runs out.
If it never comes back, the crontab is not running `schedule:run`.

## JavaScript

### "$(...).modal is not a function"

Bootstrap 5 has no jQuery plugins. Use `bootstrap.Modal.getOrCreateInstance(element).show()`.

### "Calendar is not defined"

The library loads on demand. Wrap your code in `window.nina.calendar().then(function() { ... })`.

### Scripts stop working with NINA_CSP on

Inline scripts need a nonce. See [Security](security.html).

### Logging out gives a 405

It is POST only. Add class `post-link` to the link.

## Getting more detail

| To see | Run |
| --- | --- |
| Every route | `php artisan route:list` |
| What a setting resolves to | `php artisan config:show nina` |
| Pending migrations | `php artisan migrate:status` |
| Pending data migrations | `php artisan migrate:data --status` |
| The application's log | `tail storage/logs/laravel.log` |
