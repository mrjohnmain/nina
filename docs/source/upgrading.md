# Upgrading a site

One command does it, from the root of the site. Run it from a shared NINA checkout, rather than the
site's `vendor`, as that may be an older version or not work at all.

```bash
php ../nina/bin/nina-upgrade            # Shows what would happen, changing nothing
php ../nina/bin/nina-upgrade --apply    # Does all of it
```

It is safe to run again, including after fixing whatever stopped it.

| Option | What it does |
| --- | --- |
| `--path=DIR` | Works on a site elsewhere |
| `--code-only` | Only changes the site's files, with no Composer, database or build |
| `--no-db-backup` | Carries on where a backup is not possible |

The full steps, what behaves differently in NINA 2 and how to go back are in `UPGRADING.md`, in the
package. In short, it:

1. checks the machine, before changing anything
2. saves every file to a Git ref, and the database to `storage/app/nina-upgrade`
3. sets up `nina-config`, and installs NINA
4. changes the site's code, deleting only files that match known stock copies
5. updates the database, then builds the assets
6. checks the site, and lists what only you can decide

## What it cannot do for you

| It lists | You need to |
| --- | --- |
| Data migrations on a database with users | Check whether the rows already exist, then run `migrate:data` |
| A changed `bootstrap/app.php` | Move what it holds, then replace it |
| JavaScript using removed Bootstrap plugins | Use `bootstrap.Modal.getOrCreateInstance()` and similar |
| Removed classes and packages | Change them, or require the package in the site |
| Links to actions that are now POST only | Add class `post-link` or `ajax-link` |
| A file that stops the build | Fix what it names, then run it again |
| Accounts with weak or missing passwords | Change or remove them |
