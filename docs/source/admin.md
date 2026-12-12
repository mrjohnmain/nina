# The admin area

At `/admin`, for users at level 1 and above.

## Finding your way around

Areas are along the top, or along the bottom on a telephone, and each area's pages are in the bar below:

| Area | Has |
| --- | --- |
| Home | The dashboard, with a count of everything, and the site's own [charts](nina-json.html#charts) |
| Shop | Sales, orders, payments, products and their types, vouchers, shops, currencies and VAT |
| Content | Pages, posts, articles, FAQs, galleries, media, links, categories, site text, calendars and forms |
| People | Users, invitations, help and form responses |
| Site | Short links, the image modifier, information, settings, the access log and updates |

People only see what their level and the site's components give them, and a site can add
[pages of its own](nina-json.html#pages). A red number is what is waiting, such as orders to send.

The moon or sun at the top changes between the dark and light themes. Until someone chooses, it follows their computer, and
their choice is kept in that browser.

Longer forms open below the navigation with every part on one page, and links to each. Leaving one with changes that have
not been saved asks first.

## Standard screens

Most resources have the same parts:

| Address | Shows |
| --- | --- |
| `/admin/post` | A page with a table |
| `/admin/post/list` | The table alone, for reloading |
| `/admin/post/data` | The table's JSON, for DataTables |
| `/admin/post/create`, `/admin/post/{id}/edit` | Forms, usually in a modal |
| `/admin/post/full`, `/admin/post/full/{id}` | A full-screen editor, for content |

They are built on `MrJohnMain\Nina\Http\Controllers\Admin\Controller`, which provides `index`, `list`,
`data` and `show`, and whose views are `nina::admin.{route name}.*`.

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
