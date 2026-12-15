# Forms and widgets

## Forms

With the `form` component on, people can build forms at `/admin/form`, without a developer.

1. Create a form, with a reference such as `contact`, and text to show above it.
2. Add its fields, which come next, each with a kind, a placeholder and whether it is required. Drag them into order.
3. Optionally, on its Details, add words that hold a response back as spam, and turn on the captcha.

Each response is emailed to [whoever is notified](users.html#who-to-notify).

Then show it in any view:

```blade
{!! Widget::form('contact') !!}
```

The argument is the form's reference.

### What happens on submission

1. A filled-in honeypot field makes it look like it worked, and stores nothing.
2. Required fields are validated, and the captcha outside the local environment.
3. The response is stored, and shown at `/admin/form/{id}/response`, and with every other form's at `/admin/response`.
4. They are emailed, unless one of those words holds the response back.

Held responses can be released from the admin area. Each step is logged. Submissions are rate limited.

## Widgets

A widget is a small embedded feature, which draws itself and handles its own form. NINA has these:

| Widget | What it does | Needs |
| --- | --- | --- |
| `form` | A form built in the admin area | `form` component |
| `qr` | A QR code generator | |
| [`calendar`](#calendars) | A calendar, or a Google calendar | `calendar` component, or a Google key |
| [`booking`](#bookings) | Booking places at an appointment | `calendar` component |
| [`countdown`](#countdowns) | The time left until a moment or a calendar's next event, or, given nothing, visitors' own timers | |
| [`newsletter`](#newsletters) | Signing up to a newsletter, confirmed by email | `newsletter` component |
| [`poll`](#polls) | A one-question poll | `poll` component |
| [`opening-hours`](#opening-hours) | Opening hours, and whether it is open now | `opening-hours` information |
| [`map`](#maps) | A map with a pin | |
| [`feed`](#feeds) | The latest posts, articles or products | That component |
| [`timer`](#timers) | A time tracker, of named timers to start and stop | |
| [`dice`](#dice) | Dice to roll | |
| [`checklist`](#checklists-and-notes) | A list to tick off | |
| [`notes`](#checklists-and-notes) | A notepad | |

The last four live in the visitor's browser, so send nothing to the server.

### How they look

Every widget is a small app: a card with a title bar in the site's colour, its own surface and a footer for
notes, so it stands out from the page around it. They share their buttons, rows, panels and large figures, and
use Bootstrap's primary colour unless told otherwise. A site restyles all of them with these variables, set on
`.nina-app` or on one widget, such as `.nina-dice`:

| Variable | What it is |
| --- | --- |
| `--nina-app-accent` and `--nina-app-accent-ink` | The title bar, main buttons and anything running, and the text on them |
| `--nina-app-surface` | The card |
| `--nina-app-sunken` | Panels and rows set into it |
| `--nina-app-ink` and `--nina-app-muted` | Text, and quieter text |
| `--nina-app-line` | Borders |
| `--nina-app-radius` and `--nina-app-inner-radius` | The card's corners, and those of everything in it |
| `--nina-app-shadow` | The card's shadow |
| `--nina-dice-felt` | The dice tray |

```css
.nina-app {
    --nina-app-accent: #7a1f3d;
    --nina-app-radius: .5rem;
}
```

The titles are in `nina::widget`, and the bar is `nina::widget.partials.bar`, which a site's own widgets can
include to match.

Every widget fits a telephone. A calendar shows a list of the week there:

![A calendar, dice and a booking form on a telephone](widget-telephone.jpg)

The pictures are taken by `tests/browser/widget-screenshots.mjs`, from the sample records in
`tests/browser/widget-gallery.php`, with a site's styles. A site adds its own in `App\Widgets`, and one with the same
name replaces NINA's. A widget's name can only have letters, numbers, `-` and `_`, and its class must implement
`MrJohnMain\Nina\Interfaces\Widget`.

```php
namespace App\Widgets;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Interfaces\Widget;
use MrJohnMain\Nina\Models\Base;

class Newsletter implements Widget
{
    public function __construct(?Base $model = null)
    {
    }

    public static function load($reference)
    {
        return new self;
    }

    public function render()
    {
        return view('widget.newsletter');
    }

    public function process(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        return 'Thank you for subscribing.';
    }
}
```

Use it by name, with `render` or a method named after it:

```blade
{!! Widget::newsletter() !!}
{!! Widget::render('newsletter', null) !!}
```

Some widgets take options as well, such as `Widget::dice('2d6', ['choose' => false])` or
`Widget::render('dice', '2d6', ['choose' => false])`. A widget's `load()` receives them as a second argument,
`load($reference = null, array $options = [])`, and one that does not declare it ignores them.

Its form posts to the `widget.store` route. Class `widget-form` submits in the background and shows
what `process()` returned:

```blade
<div class="widget">
    {!! Form::open(['route' => ['widget.store', ['newsletter']], 'method' => 'post', 'class' => 'widget-form', 'data-reset-form' => 1]) !!}
        {!! Form::email('email', '', ['class' => 'form-control', 'required']) !!}
        <input type="submit" class="btn btn-primary" value="Subscribe">
    {!! Form::close() !!}
</div>
```

`process()` can return a message, or a whole `Response`.

Its route works whether or not the `form` component is on.

## Calendars

`Widget::calendar()` embeds a calendar from `/admin/calendar` by its reference or ID, or any public Google
calendar by its ID:

```blade
{!! Widget::calendar('events') !!}
{!! Widget::calendar('team@group.calendar.google.com') !!}
```

![A calendar of appointments by month, with weekly repeats](widget-calendar.jpg)

A calendar of appointments fetches only the weeks being looked at, from the `calendar.events` route, so a
long-running calendar stays quick. A Google calendar is fetched by the browser straight from Google, with the
calendar's own API key or `GOOGLE_CALENDAR_API_KEY`; a Google calendar ID only works with the latter. The key is
seen by visitors, so restrict it to the site's address and the Calendar API in Google Cloud. Only active
calendars are embedded.

On a phone, calendars show a list of the week instead of columns. Several can share a page. Times are shown in
the site's time zone wherever the visitor is, as appointments' own pages and bookings are.

## Timers

`Widget::timer()` embeds named timers that visitors start and stop, with a running total. They are kept in
the browser's local storage, so they keep counting while the visitor is on another page or has closed the
browser, and stay in step across tabs. Nothing is sent to the server. A reference keeps separate sets apart:

```blade
{!! Widget::timer('project-a') !!}
```

![Three timers, one running, with their total](widget-timer.jpg)

Where the browser refuses storage, such as in some private windows, timers last until the page is left.

## Bookings

An appointment takes bookings once **Take bookings** is on in its form at `/admin/calendar`, optionally with
a number of places at each time. Its own page then has the form, and any view can too, by its ID:

```blade
{!! Widget::booking(12) !!}
```

![Booking a repeating workshop, with the places left at its next time](widget-booking.jpg)

A repeating appointment offers its next `nina.widgets.booking-dates` times, each showing the places left, and
one booking can take up to `nina.widgets.booking-places`. Each person gets an email to confirm their booking,
and [whoever is notified](users.html#who-to-notify) gets one too. The appointment's form lists who has booked
the times still to come, and its table how many places are booked at them. Bookings at the same moment wait
their turn, so a time cannot be overbooked, and one email address, whatever its case, can only book a time once.
Names cannot have square or angle brackets, which would otherwise make links in the emails.

Moving an appointment moves the bookings still to come to the same time of the new start, and emails each
person to say so. How it repeats cannot change while people have booked times still to come, as there would
be no knowing which new time each booking is for; make a new appointment instead.

Deleting an appointment, or the calendar it is in, cancels the bookings still to come: each person is emailed
to say so, and their places are freed. Bookings already past are kept as a record of who came.

Nothing checks that a booking's address is real, so on a public site turn on [the captcha](#captchas).

## Countdowns

`Widget::countdown()` counts down the days, hours, minutes and seconds to a time in the site's time zone, or
to a calendar's next event, linked to its page:

```blade
{!! Widget::countdown('2027-06-01 09:00') !!}
{!! Widget::countdown('calendar:events') !!}
```

![A countdown to a calendar's next event](widget-countdown.jpg)

Given nothing, it is **Timers**: visitors make their own, kept in their browser. Each counts up from zero, the
first choice, to start, pause and reset as a work timer; counts down for a length of time, like a kitchen timer;
or counts down to a moment. One that
runs out shows as finished, with a short beep if the page is open, and keeps counting while they are away. The
`list` option keeps separate sets apart:

```blade
{!! Widget::countdown() !!}
{!! Widget::countdown(null, ['list' => 'kitchen']) !!}
```

![A visitor's timers: a kitchen timer running, one paused, one finished and one to a date](widget-countdowns.jpg)

## Newsletters

With the `newsletter` component on, `Widget::newsletter()` signs people up. They are only on the list once
they confirm, from a link that is emailed to them, and every newsletter should include their link to leave.
Both links ask before acting, as some email scanners open links by themselves. A reference keeps lists apart:

```blade
{!! Widget::newsletter() !!}
{!! Widget::newsletter('events') !!}
```

![Signing up to a newsletter](widget-newsletter.jpg)

It says the same thing whatever happens, so that nobody can find out who is on a list, and sends nothing to an
address that was sent a link in the last ten minutes. Signing up again before confirming sends the same link,
so an earlier email still works. `/admin/newsletter-subscriber` lists everyone, and
**Download subscribers** gives those confirmed, with their links to leave, as CSV for a mailing service. A value
that a spreadsheet would run as a formula starts with `'`.
NINA does not send the newsletters themselves.

## Polls

With the `poll` component on, polls are made at `/admin/poll`, with one answer on each line, and embedded by
reference:

```blade
{!! Widget::poll('favourite-colour') !!}
```

![A poll before voting](widget-poll.jpg)

![A closed poll's results](widget-poll-results.jpg)

Each browser votes once, known by a cookie. Only a keyed hash of the cookie is stored, so a vote cannot be
traced to anyone, and someone can vote again from another browser. After voting, or once the poll closes,
people see the results, unless **Show the results to voters** is off. Changing an answer's words in the
admin area removes its votes, and the poll's form shows the results so far.

## Opening hours

`Widget::openingHours()` shows the `opening-hours` information as a table, with whether it is open now, in
the site's time zone, and when that changes. Write one line for each row, such as:

```text
Monday to Friday: 9am to 5.30pm
Saturday: 10 to 4
Sunday: Closed
Bank holidays vary
```

![Opening hours, saying it is open now and until when](widget-opening-hours.jpg)

Days can be names, short names, ranges such as `Fri to Mon`, lists, `Weekdays`, `Weekends` or `Daily`. Hours
can be `9am to 5pm`, `9 to 5`, `09:00-17:00`, `noon to midnight`, `6pm to 2am`, `24 hours` or several ranges
such as `11 to 3, 6 to 10pm`. Ranges that meet, including across midnight, count as one, so it says when it
really closes, and open all day every day says so. A line that cannot be read still shows, and is left out of working out whether
it is open; if none can be read, only the table shows. A later line for a day replaces an earlier one.
`Widget::openingHours('summer-hours')` uses another information record.

## Maps

`Widget::map()` shows a map with a pin, with a link to a bigger one, and needs no API key. Coordinates use
OpenStreetMap and an address uses Google Maps; with neither, it shows the `address` information:

```blade
{!! Widget::map('51.5034, -0.1276') !!}
{!! Widget::map('10 Downing Street, London') !!}
{!! Widget::map() !!}
```

![A map of coordinates, with a pin](widget-map.jpg)

The map comes from that service's site, which can see the visitor's address, so mention it in your privacy
policy.

## Feeds

`Widget::feed()` lists the latest `nina.widgets.feed-items` posts, articles or products that the visitor can
see, newest first with a short summary, optionally from one category:

```blade
{!! Widget::feed('post') !!}
{!! Widget::feed('article:guides') !!}
```

![The latest posts, each with its date and summary](widget-feed.jpg)

## Dice

`Widget::dice()` rolls any mix of D4, D6, D8, D10, D12, D20 and D100, up to 20 of each. Clicking a die adds
one of it, and the round button beside them rolls. The dice are thrown from it across the page, on top of
everything, tumbling and flickering through their faces until they land in the widget, beside a large total,
unless the visitor prefers reduced motion. Each is drawn in its own shape and colour, with the highest faces in
gold. A D100 is rolled as real percentile dice are: a D10 marked in tens and another in units, read together,
with 00 and 0 making 100. Rolls use the browser's cryptographic random numbers, with every face equally likely.
Each kind's total and the last ten rolls are shown too. It can start with some dice chosen:

```blade
{!! Widget::dice('2d6+1d20') !!}
```

With `choose` off, visitors only roll the dice given, as for a game that always uses the same:

```blade
{!! Widget::dice('2d6', ['choose' => false]) !!}
```

![The dice thrown across the page](widget-dice-rolling.jpg)

![Two D6 and a D20 rolled, the highest face picked out, with the total](widget-dice.jpg)

## Checklists and notes

`Widget::checklist()` is a list to add to, tick off, put in order and clear, and `Widget::notes()` notes to
create, edit and delete, each with a title, saved as they are typed and listed with the latest first. Both are kept in the browser's local storage and stay in step across tabs, and with
another of the same on the page, like timers. A reference keeps separate ones apart:

```blade
{!! Widget::checklist('packing') !!}
{!! Widget::notes('ideas') !!}
```

![A checklist with two items ticked off](widget-checklist.jpg)

![Notes listed beside the one being edited](widget-notes.jpg)

## How often they are used

NINA logs each time a widget is shown or used, with when, the page and which one, in `log_widgets`, listed at
`/admin/widget-usage` with the newest first. It logs each time one is drawn on a page, each form sent, and what
visitors do with those that live in their browser, such as each roll of the dice or timer added, which their
scripts report to the `widget.usage` route. Nothing about who used them is kept, not even an address, so it needs
no consent.

It leaves out the admin area, the command line, pages a browser fetches ahead of time, and submissions caught by
a honeypot. The page is always the one the request came from, whatever a script says, and a script can only
report what its widget does. `php artisan nina:prune-logs` deletes old rows with the other logs, after
`nina.log.retention-days`. Set `NINA_WIDGET_USAGE=false` to stop logging.

A site's own widget scripts can report uses too, once their actions are listed in `nina.widgets.usage-actions`:

```php
'usage-actions' => ['newsletter' => ['open']],
```

```js
import { logUse } from '../../vendor/mrjohnmain/nina/resources/assets/js/modules/usage.js';

logUse(widgetElement, 'newsletter', 'open');
```

## Captchas

Set `nina.widgets.captcha` to ask for a captcha on bookings and newsletter sign-ups outside the local
environment. Both also have a honeypot, and every widget's submissions are rate limited.

## Scripts and styles

A widget needs nothing else on the page. The first one drawn in a request brings NINA's frontend scripts and
styles with it, through Vite, so it works in any layout, or none. A page whose layout already loads them is
unaffected, as browsers only run a script once. Each widget's own script then loads only on pages that have it,
and one added to the page later, such as in a modal, starts by itself. Set `nina.widgets.assets` to `false` for
a site whose layouts always load NINA's scripts, or to another Vite entry.

## QR codes

`/admin/qr` creates them from an address, and `Widget::qr()` embeds the generator. The defaults are in
`nina.qr`.

## Forms of your own

For a form written by hand, `Form` and `Html` build the fields, and the
[class names](frontend.html) handle submission:

```blade
{!! Form::open(['route' => 'contact.store', 'class' => 'ajax-form']) !!}
    {!! Form::text('name', old('name'), ['class' => 'form-control']) !!}
    <button class="btn btn-primary">Send</button>
{!! Form::close() !!}
```

```php
public function store(Request $request)
{
    $request->validate(['name' => 'required|min:2']);

    return $this->sendSuccess('Thank you');
}
```
