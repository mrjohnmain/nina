# Frontend assets

## How the build works

Vite builds three bundles, whose entry points are generated each time from what is in the site:

| Bundle | Entry | Loaded by | Contains |
| --- | --- | --- | --- |
| Public | `resources/js/nina-app.js` | `nina::common.head` | NINA's scripts and styles, then the site's |
| NINA's admin pages | `resources/js/nina-panel.js` | `nina::layouts.panel` | NINA's Vue pages. A site cannot add to it, as they are the same everywhere |
| A site's own admin pages | `resources/js/nina-admin.js` | `nina::layouts.admin` | Bootstrap, the navigation and NINA's scripts, then the site's |

NINA's come first, so a site can override them. A layout of your own loads a bundle with:

```blade
@vite('resources/js/nina-app.js')
```

The script loads the CSS as well, so there is no separate call for it. Never edit an entry file.

## What goes where

| Put | In | Becomes |
| --- | --- | --- |
| Scripts | `resources/js` or `resources/assets` | Part of the public bundle |
| Admin scripts | Named `admin.*`, or in a directory called `admin` | Part of the admin bundle |
| Styles | `resources/sass`, `resources/css` or `resources/assets` | Part of a bundle, by the same rule |
| Images, fonts and files | `resources/images`, `resources/fonts`, `resources/files` | Copied to the same name in `public` |
| Anything else | `resources/assets` | Copied to `public/assets`, except server code and secrets |

Files are skipped if:

- their name ends in `.old.js` or similar
- a stylesheet's name begins with `_`, which makes it a partial
- another stylesheet imports them, as they rely on what it defines

After adding a file while `npm run dev` is running, restart it to pick the file up.

## Building

| Command | Use it |
| --- | --- |
| `./compile` | After changing dependencies, and for a deployment. Syncs the lockfile, then runs `npm ci` and the build |
| `npm run build` | To build without touching dependencies |
| `npm run dev` | While working, with hot reloading |
| `npm run watch` | While working, to rebuild into `public/build` |

Commit `package-lock.json`. All sites share `nina-config/package.json`, so a new dependency goes there
rather than in a site.

## Styles

Sass finds packages in `node_modules` and partials in `resources/sass`, `resources/assets/sass` and
NINA's own, so these all work:

```scss
@use 'bootstrap/scss/bootstrap' as bs;
@import 'variables';
```

Webpack's `~` prefix, as in `@import '~bootstrap/...'`, does not work. `nina-upgrade` removes it.

The theme is Bootstrap 5, so a site's own styles usually only need its variables and additions.

## Libraries available

These load on every page apart from NINA's own admin ones, and all but Font Awesome are available as globals: jQuery, Bootstrap 5,
Tom Select, Flatpickr, Autosize, Day.js and Font Awesome. Bootstrap has no jQuery plugins, so use
its own API:

```js
bootstrap.Modal.getOrCreateInstance(document.querySelector('#thing')).show();
```

| Library | Where it loads | How to use it elsewhere |
| --- | --- | --- |
| TinyMCE | On demand, on a site's own admin pages with a `textarea.editor` | `import` `tinymce` in your own script |
| FullCalendar | On demand, on pages with a calendar | `window.nina.calendar().then(function() { ... })` |

## Behaviour you get from class names

NINA's scripts add behaviour to any element with these classes, on public pages and those a site adds to the admin area.

### Links

| Class | What it does | Options |
| --- | --- | --- |
| `post-link` | Submits a POST to its `href`, with the CSRF token. For logging out and similar | |
| `ajax-link` | POSTs to its `href` in the background and shows the result | `data-confirmation="Are you sure?"` |
| `modal-toggle` | Loads its `href` into a modal | `data-wide`, `data-full-width`, `data-sub-modal` |
| `navigate` | Makes any element go to its `href` when clicked | |

```blade
<a href="{{ route('logout') }}" class="post-link">Log out</a>

<a href="{{ route('workshop.restart') }}" class="ajax-link" data-confirmation="Restart now?">Restart</a>

<a href="{{ route('user.address.create', $user->id) }}" class="modal-toggle" data-wide="1">Add an address</a>
```

### Forms

| Class | What it does | Options |
| --- | --- | --- |
| `ajax-form` | Submits in the background and shows the response | `data-load="#a #b"` reloads those elements afterwards |
| `widget-form` | The same, for [widgets](forms-widgets.html) | `data-reset-form`, `data-hide-form`, `data-hide-modal`, `data-load`, `data-message-inline` |

A controller answering these returns JSON through `sendSuccess()` and `sendFailure()`, which
`Http\Controllers\Controller` provides:

```php
return $this->sendSuccess('Saved');
return $this->sendFailure('That could not be saved', 422);
```

### From your own scripts

Everything is under `window.nina`:

| Object | Holds |
| --- | --- |
| `window.nina.app` | The behaviour above, and `postTo(url)` and `loadAjax()` |
| `window.nina.notification` | `successNoticePopup(message)`, `errorNoticePopup(message)`, `errorResponse(response)`, `confirmCallback(message, callback)` |
| `window.nina.frontend` | Public pages |
| `window.nina.admin` | Admin pages |
| `window.nina.calendar()` | Loads FullCalendar, with `mount(element)` and `mountAll(root)` for NINA's embeds |
| `window.nina.timer()` | Loads the timer widget's script |
| `window.nina.widgets(root)` | Starts the widgets inside an element, which happens by itself for those added after the page loaded |

Every AJAX request made with jQuery sends the CSRF token automatically. NINA also handles errors
from them: a 401 opens the login modal if the page has one, and a 403 or 500 shows a message.

## Scripts in a view

With `NINA_CSP` off, a `<script>` tag needs nothing special. To use the Content Security Policy, give
each one a nonce. `nina-upgrade` lists any without.

```blade
<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
    // ...
</script>
```

Use `@section('assets')` for one page's scripts and styles.
