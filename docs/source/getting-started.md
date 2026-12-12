# Getting started

## What you need

- PHP 8.4 or newer, with the extensions Laravel requires
- Node 22.12 or newer, with npm
- Composer and Git
- MySQL or MariaDB
- SSH access to the NINA and `nina-config` repositories
- A shared NINA checkout, beside your sites

## Create a site

From the directory that holds your sites:

```bash
php nina/bin/nina-new mysite \
    --name="My Site" \
    --url=http://mysite \
    --components=page,post,faq,text,form \
    --admin=you@example.com
```

It asks for the database password, or reads it from `NINA_DB_PASSWORD`, so that it never appears
on a command line. It then:

1. writes the site's files and a `.env` with a new `APP_KEY`
2. creates a Git repository and adds `nina-config` as a submodule
3. links the shared build files into the site
4. creates the database
5. installs NINA with Composer
6. runs the migrations and data migrations
7. builds the assets
8. creates the first administrator, and shows their password **once**

All of its options:

| Option | What it does | Default |
| --- | --- | --- |
| `--name=NAME` | The site's name | The directory's name |
| `--url=URL` | Its address | `http://DIRECTORY` |
| `--components=LIST` | Components to turn on, separated by commas | None |
| `--admin=EMAIL` | Create the first administrator | Nobody |
| `--db=NAME` | The database to create | The directory's name |
| `--db-host=HOST` | The database server | `127.0.0.1` |
| `--db-port=PORT` | Its port | `3306` |
| `--db-user=USER` | Its user | `root` |
| `--nina-path=DIR` | Symlink this NINA checkout in, for developing NINA itself | The released package |
| `--no-install` | Only write the files | Off |

## Point a web server at it

The site's `public` directory is the web root, and it includes an `.htaccess` for Apache. For a
quick look, without a web server:

```bash
php artisan serve
```

`APP_URL` matters outside the local environment, as requests for any other host are refused.
See [Security](security.html).

## Check it

```bash
php artisan nina:doctor
```

This checks the settings, files, database, accounts and components, and says how to fix anything
wrong. It exits with an error if there is a problem, so it can also run during a deployment.

## What a new site contains

```text
mysite/
├── app/Providers/AppServiceProvider.php   Hooks for this site
├── bootstrap/app.php                      One line, which hands over to NINA
├── config/nina.php                        Only what this site changes
├── database/data/                         This site's data migrations
├── database/migrations/                   This site's schema migrations
├── nina-config/                           Shared build files (a submodule)
├── nina.json                              This site's parameters and permissions
├── public/                                The web root
├── resources/js/app.js                    This site's scripts
├── resources/sass/app.scss                This site's styles
├── resources/views/                       This site's views
└── routes/web.php                         This site's routes
```

`composer.json`, `package.json`, `vite.config.js`, `compile` and `publish` are links into
`nina-config`, so they are shared by every site and ignored by Git.

## Your first page

Add a route to `routes/web.php`:

```php
Route::get('about', 'AboutController@show')->name('about');
```

Add the controller in `app/Http/Controllers/AboutController.php`:

```php
<?php

namespace App\Http\Controllers;

class AboutController extends \Illuminate\Routing\Controller
{
    public function show()
    {
        return view('about')->with('title', 'About us');
    }
}
```

Add the view in `resources/views/about.blade.php`:

```blade
@extends('nina::layouts.app')

@section('content')
    <div class="container">
        <h1>{{ $title }}</h1>
        <p>This page uses NINA's layout, menu, footer and assets.</p>
    </div>
@endsection
```

Then see [Templates and views](templates.html) to make it your own.

## Turn things on

```bash
php artisan nina:component                    # Lists them
php artisan nina:component gallery --enable   # Turns one on and creates its tables
```

See [Components](components.html) for what each one does.

## Everyday commands

| To | Run |
| --- | --- |
| Build the assets | `./compile`, or `npm run build` once dependencies are installed |
| Rebuild as you edit | `npm run watch` |
| Apply migrations | `php artisan migrate` |
| Apply data migrations | `php artisan migrate:data` |
| Refresh category counts and visibility | `php artisan cache:run` |
| Clear every cache | `php artisan optimize:clear` |

## Create an empty database by hand

If you used `--no-install`, or restored the files somewhere else:

```bash
git submodule update --init
composer install
php artisan migrate
php artisan migrate:data
php artisan nina:install you@example.com
./compile
```
