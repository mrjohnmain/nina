# NINA

NINA stands for **NINA: InterNet Architecture**. It is a Laravel 13 package that turns a nearly empty Laravel application into a complete
website: public pages, an admin area, users, content, forms, shops and paid plans. A site
holds only what is unique to it, and everything else comes from the package.

A site is made of three parts:

| Part | What it is | Where it lives |
| --- | --- | --- |
| The NINA package | Models, controllers, views, routes, migrations and assets | `vendor/mrjohnmain/nina` |
| `nina-config` | The shared `composer.json`, `package.json`, Vite config and build scripts | A Git submodule, linked into the site's root |
| The site | Its own views, routes, styles, models and settings | Everything else |

## Find what you need

| To | Read |
| --- | --- |
| Create a site | [Getting started](getting-started.html) |
| Build a shop | [Building a shop](shop.html) |
| See every command | [Command line](cli.html) |
| Change how pages look | [Templates and views](templates.html) |
| Add to the admin area | [nina.json](nina-json.html) |
| Add pages and addresses | [Routing](routing.html) |
| See everything NINA can do | [Components](components.html) |
| Add scripts and styles | [Frontend assets](frontend.html) |
| Add models and controllers of your own | [Extending a site](extending.html) |
| Move an older site across | [Upgrading a site](upgrading.html) |
| Fix something | [Troubleshooting](troubleshooting.html) |

## The ideas that explain the rest

**A site's own always wins.** If a site has a class, view, route or config value, it is used
instead of NINA's. A site starts empty and only gains what it changes.

**Components are switched on, not installed.** Posts, products, forms and the rest are all in
the package. Turning one on registers its behaviour, adds its admin pages and creates its tables
at the next migration. See [Components](components.html).

**Everything comes in two halves.** Most features have a public side, in `resources/views/post`
for example, and an admin side under `/admin`, which a [controller describes](admin.html#how-its-pages-are-made).

**Access is a level.** Each user has a level from 0 to 4, and each admin page needs a minimum.
See [Users and access](users.html).

## Browsing these pages

Press <kbd>/</kbd> to search. The pages work when opened directly from disk, or from a site with:

```bash
php artisan nina:docs          # Serves them at http://127.0.0.1:8088
php artisan nina:docs --path   # Shows the file to open
```

The pages under **Reference** are generated from the code. After changing NINA, or these pages in
`docs/source`, rebuild them with `composer docs`.
