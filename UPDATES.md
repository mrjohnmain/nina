# Repository update notes

This repository snapshot combines the Nina release-manager work and the
package-level test-suite work from the preceding updates.

## Release manager

- Added cached version and release-tag status in `VersionManager`.
- Added the `nina:version-cache` Artisan command and registered it with Nina's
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
  Nina traits; selected database-backed trait scopes are exercised against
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
  two controllers; the URL controller/model now resolve through Nina's PSR-4
  namespace.

## Verification

All 881 PHP files outside the bundled `images/vendor` assets passed PHP syntax
checks, the changed JavaScript passed `node --check`, and the Composer and
PHPUnit configuration files passed JSON/XML parsing. The PHPUnit suite itself
could not be executed in this environment because Composer and the PDO SQLite
extension are not installed. The GitHub Actions workflow runs it in a suitable
PHP environment.


## Deployment SSH and rollback fix

- Composer child processes now receive the same `GIT_SSH_COMMAND` identity, known-hosts file and strict host-key checking used by Nina's Git library.
- Git URL rewrite environment settings redirect legacy `git@bitbucket.org:` and `ssh://git@bitbucket.org/` URLs to `git@ssh.bitbucket.org:` without editing the host application's Composer files.
- Empty `COMPOSER_BINARY` configuration now falls back to `composer`; invalid empty process commands are rejected with a useful error.
- Rollback verifies Composer file restoration and records which rollback stage failed.
- Added isolated unit tests for Composer's SSH environment and missing-key handling.


## Deployment follow-up

- Added a narrowly scoped Git `safe.directory` exception to the environment passed to Composer, covering the Nina checkout under the host application's `vendor` directory without changing global Git configuration.
- Kept the Bitbucket SSH identity and legacy-host URL rewrites for Composer's Git subprocesses.
- Added PHP CLI executable resolution for Artisan subprocesses, falling back to the executable found on `PATH` when the PHP runtime does not expose a usable `PHP_BINARY`. This also prevents rollback cache-clearing from attempting to launch an empty command.
- Extended Git environment tests to assert the scoped safe-directory configuration.

## Composer-installed Nina command runner

- Added `bin/nina` and registered it through Composer's `bin` configuration, so consuming applications receive `vendor/bin/nina` automatically.
- The runner locates the Laravel application, forwards Artisan arguments and exit status, and runs under the configured service account (`NINA_CLI_USER`, default `_www`). It supports overrides for the project root, HOME and Composer home.
- Documented installation and use in the package README. No Composer lifecycle hook or automatic privileged command was added.
- Hardened SSH-key resolution by preferring an explicitly exported `NINA_GIT_SSH_KEY`, clearing PHP's filesystem stat cache before checking it, and reporting whether the file or readability check failed.


## Shared Vite asset bundles

- Nina's default frontend and admin layouts now load the generated `resources/js/app.js` and `resources/js/nina-admin.js` entries.
- The shared `nina-config` build combines Nina's app/admin JavaScript and Sass with each host site's matching assets, and Laravel's `@vite` directive emits the associated CSS automatically.
- `frontend.scss` is now an additive stylesheet; the shared app bundle includes `app.scss` separately, avoiding a duplicate copy of the base Nina styles.


## Security and structure update

Sites should take this release as soon as possible. See the sections below before
updating, because a few behaviours change.

### Check on every site

- `SELECT id, level, email FROM users WHERE password IS NULL`. Before this release any
  of these accounts could be claimed by a guest who knew its ID and email address.
- Look for the admin account made by `data/2020_03_07_143500_admin_user.php`, whose
  password is `qwerty`.
- Stored page content is only sanitised when next saved. Review anything an author
  you do not fully trust has written.

### What changes on updating

- First-password links are now signed and last 7 days. Links already sent stop
  working, and those people can use the forgotten password page instead.
- Rich text loses scripts and event handlers when saved. Set `nina.content.sanitise`
  to false on a site that relies on embedding them.
- Deactivated users are logged out on their next request.
- Request logs only record with the `log` component on.
- A site's published `config/nina.php` now gains every default it omits, so a
  component named in `.env` but missing from that file starts working.
- Passport, Socialite, Pheanstalk, Browsershot, Disqus, the Google API client and
  DBAL are no longer installed. A site using one must require it itself.
- PHP 8.4 is now the minimum.

### New options, all off by default

`NINA_UPGRADE_RUNNER=scheduled`, `NINA_CSP=report-only`,
`nina.routes.only-enabled-components` and `nina.registration.mode`. See the README.
