# The admin area

At `/admin`, for users at level 1 and above.

## Finding your way around

Areas are down the side, with the current one's pages beside them. On a tablet the pages are behind a menu button, and on a
telephone the areas are along the bottom:

| Area | Has |
| --- | --- |
| Home | The [dashboard](#the-dashboard) |
| Shop | Sales, orders, payments, products and their types, vouchers, shops, currencies and VAT |
| Content | Pages, posts, articles, FAQs, galleries, media, links, categories, site text, calendars and forms |
| People | Users, invitations, help and form responses |
| Site | Short links, the image modifier, information, settings, the access log, widget usage and updates |
People only see what their level and the site's components give them, and a site can add
[pages of its own](nina-json.html#pages). A red number is what is waiting, such as orders to send.

The moon or sun at the top changes between the dark and light themes. Until someone chooses, it follows their computer, and
their choice is kept in that browser.

The search, or Ctrl+K or ⌘K, finds any page of the admin area, and users, content and products by name. In a form, Ctrl+S or
⌘S saves. Leaving one with changes that have not been saved asks first.

**Your details**, under your name at the top, is for changing your own name, email and password, whatever your level.

On a telephone, each row of a table becomes a block:

![The dashboard, a table and a form on a telephone](admin-telephone.jpg)

## Components that are off

A [component](components.html) that is off is not in the admin area at all: not in the menu, the search, the dashboard or other
records' forms, and its addresses lead to the site's home page. Nothing looks for its tables either, which may not exist.

## The dashboard

![The dashboard, with what needs attention, and visitors and new users compared with the period before](admin-dashboard.jpg)

Everyone has their own, made of widgets. *Customise* adds them from a library, removes them, changes their width, and moves them by
dragging or with the arrows. It is saved as it is changed, and *Start again* goes back to the widgets it began with.

![Adding widgets from the library](admin-widgets.jpg)

It covers the last 7 days, 30 days, 13 weeks or 12 months, compared with the period before. The library has:

| Group | Has | When |
| --- | --- | --- |
| Overview | What is waiting for someone, such as orders to send, open help tickets and drafts | Always |
| Sales | Sales, orders, average order, checkouts finished and best sellers | `commerce` is on |
| Visitors | Unique visitors, page views, visitors by page, referrers, search terms, campaigns, devices, busiest hours, broken links and the latest visits | [`visits`](components.html#visits) is on |
| Subscriptions | Subscribers, what they bring in a month, and users by plan. Income is the paid plan's `price` in `nina.plans` for each, rather than what Stripe took | `billing` is on |
| People | New users, form responses and help tickets | For admins, with `form` and `help` for the last two |
| Content | Views of pages, posts, articles and products | Any of them is on |
| Logs | Logins, failed logins and short links | `log` is on |
| This site | The site's own [charts](nina-json.html#charts) | They are in `nina.json` |

Authors only have Overview, Content and This site. A new dashboard starts with a few of each kind, for what the site uses.

A widget is described once, in `MrJohnMain\Nina\Library\Dashboard`, as a `figure`, `trend`, `bars`, `columns` or `table`, with a function that
finds what it shows. That only runs for people who have chosen it, and if it fails, the rest of the page is still shown.

## How its pages are made

![A table of posts, with ways to search, sort and narrow it down](admin-table.jpg)

Every page is a Vue one, through [Inertia](https://inertiajs.com), in `resources/assets/js/panel`. Laravel keeps the routes, permissions
and validation, and does the sorting, searching and paging of tables, so there is no table library. They are built into each
site's `resources/js/nina-panel.js`.

A kind of record needs only a controller that extends `Admin\ResourceController` and describes its table and form. There is no
JavaScript to write:

```php
class LinkController extends ResourceController
{
    protected function columns() {
        return [['key' => 'name', 'label' => 'Name'], ['key' => 'active', 'label' => 'Active', 'type' => 'boolean']];
    }

    protected function sections($link) {
        return [
            ['title' => 'Link', 'fields' => [$this->field('name', 'Name', 'text', $link->name, ['required' => true])]],
            $this->siteFields($link),
            $this->activeSection($link),
        ];
    }
}
```

| Method | Adds |
| --- | --- |
| `columns` | The table. A column can be `text`, `short`, `number`, `date`, `datetime`, `badge`, `boolean`, `link` or `image` |
| `filters` | The buttons above it |
| `reorder` | Putting records in order by dragging, with `saveOrder` for what is sent |
| `actions`, `rowActions` | Buttons that do something, with a question to confirm it |
| `sections` | The form |
| `tabs` | Links between pages about the same record |

A field can be `text`, `email`, `url`, `number`, `date`, `datetime-local`, `password`, `textarea`, `select`, `switch`, `choices`, `tags`,
`richtext`, `images`, `files`, `media`, `file` or `repeater`, which is rows that are saved with the record. `when` shows one only for
some values of another, and `half` puts two side by side.

- `NestedResourceController` is for records within another, such as a form's fields
- The `ShowsDetails` trait is for a page about a record that is not a form, such as an order
- An action that answers with `sendSuccess()` or `sendFailure()` says so on the page it came from

Only the pages a site adds with a view of its own are Blade ones, in the same navigation, with Bootstrap.

| Address | Shows |
| --- | --- |
| `/admin/article` | A table |
| `/admin/article/create`, `/admin/article/{id}/edit` | A form |
| `/admin/search` | What the search finds, as JSON |

## Adding to it

A site can add [fields](nina-json.html#fields-on-records), [pages](nina-json.html#pages) and
[charts](nina-json.html#charts), all through its `nina.json`.

It cannot change NINA's own admin pages, which are the same on every site, so that everyone who looks after one knows
their way around the rest, and upgrading cannot break a copy. `nina:view` refuses to copy them.

## Who can see what

| Level | Adds |
| --- | --- |
| Author | Dashboard, search, text, pages, posts, articles, FAQs, links, galleries, media, categories, tags, QR codes, and their own content |
| Admin | Users, short links, image modifiers, registration tokens, calendars, forms, responses, products, purchase links, commerce, help and logs |
| Super | Settings and information |
| Mega | Releases |

The [route reference](reference-routes.html) shows the middleware on each one.

## Releases

`/admin/version/release`, for mega users, shows what is installed and installs new releases. See
[Operations](operations.html).
