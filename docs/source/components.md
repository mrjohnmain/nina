# Components

Every feature is a component. Turn each on with `php artisan nina:component NAME --enable`, or
`COMPONENT_NAME=true` in `.env` followed by `php artisan migrate`.

Turning one on creates its tables, and adds its routes and admin menu entries. Turning one off leaves
the data alone. A site can test for one with `\MrJohnMain\Nina\Library\Component::use('post')`.

| Component | In short | Tables |
| --- | --- | --- |
| [page](#page) | Standalone pages, with templates | `pages` |
| [post](#post) | A blog, by date | `posts` |
| [article](#article) | Longer content, with attachments | `articles` |
| [text](#text) | Editable snippets for templates | Always there |
| [faq](#faq) | Sorted questions and answers | `faqs` |
| [gallery](#gallery) | Image galleries | `galleries` |
| [media](#media) | A shared library of images and files | Always there |
| [link](#link) | A managed list of links | `links` |
| [calendar](#calendar) | Calendars and appointments | `calendars` |
| [form](#form) | Forms built in the admin area | `forms` |
| [product](#product) | A product catalogue | `products` |
| [purchase](#purchase) | Links to buy products elsewhere | With `product` |
| [commerce](#commerce) | Selling products through Stripe | `baskets`, `orders` |
| [billing](#billing) | Paid plans through Stripe | `usage_events`, Cashier's |
| [account](#account) | People closing their own accounts | |
| [registration](#registration) | Invitations | `registration_tokens` |
| [help](#help) | A help ticket system | `help` |
| [guide](#guide) | A site's own help pages | |
| [log](#log) | Activity logging | Always there |

Users, categories, tags, images, settings and information are always available.

## page

Standalone pages with a [template](templates.html) that sets how many text areas they have.

- Public: `/page/{id or reference}`, using the page's template
- Admin: `/admin/page`, with a full-screen editor at `/admin/page/full`
- Parts: images, media, a publish date, a view count and a preview for those who can edit it
- The default menu lists them with `nina::common.nav.page`

## post

Dated content for a blog or news section.

- Public: `/post`, `/post/{id}`, and listings by category, tag and month
- Admin: `/admin/post`, with a quick form at `/admin/post/quick` and a full-screen editor
- Parts: subtitle, abstract, images, media, categories, tags, view count, RSS through [Feedable](content.html)
- Listing options: `nina.display.post`
- Can be created from YouTube videos with `php artisan youtube:sync --post`

## article

Like posts, with attached files, for longer pieces.

- Public: `/article`, `/article/{id}`, listings by category, tag and month, and `/article/{id}/file/{file}`
- Admin: `/admin/article`, with a full-screen editor
- Listing options: `nina.display.article`

## text

Snippets of editable text for use in templates, so that people can change wording without a developer.

- Admin: `/admin/text`
- Use: `{!! Text::embed('home') !!}`, or `{!! Text::forRoute() !!}` for the text named after the current route
- NINA's default views already embed references such as `auth-login` and `faq-index`, added by its data migration

See [Content](content.html).

## faq

Questions and answers, sorted by dragging.

- Public: `/faq`
- Admin: `/admin/faq`, with images and media

## gallery

- Public: `/gallery` and `/gallery/{id}`
- Admin: `/admin/gallery`, with images and media

## media

A shared library, so that one image or file can be used by many records.

- Admin: `/admin/media`
- Public: images at `/media/image/{parent_id}/{image_id}/{size}`
- Attached to records with the `Mediable` trait
- `nina.media-for-images` makes records use it for their images

## link

- Admin: `/admin/link`
- Use: `nina::common.nav.link` in a menu, or `\MrJohnMain\Nina\Models\Link`

## calendar

Calendars of appointments, which can repeat weekly or monthly, or come from Google Calendar.

- Public: `/calendar`, `/calendar/{id}` and `/calendar/{calendar}/appointment/{appointment}`
- Admin: `/admin/calendar`
- Google: set `google`, `google_api_key` and `google_calendar_id` on the calendar in the admin area
- In your own scripts, load the library with `window.nina.calendar()`

## form

Forms built in the admin area, whose answers are stored and emailed. See
[Forms and widgets](forms-widgets.html).

- Admin: `/admin/form`, with fields, recipients, a blacklist and responses
- Use: `{!! Widget::form('contact') !!}` in any view
- Parts: honeypot, optional captcha, blacklisted words that hold a response back for release

## product

A product catalogue, without necessarily selling anything.

- Public: `/product`, `/product/{id}`, listings by category, tag and month, and files
- Admin: `/admin/product`, with option types and values, attribute types, images and files
- Library: `Product::featured()` and `Product::popular()`
- Parts: options with their own images, attributes, related products, featured and highlighted flags
- Listing options: `nina.display.product`

## purchase

Links for buying a product on other sites.

- Admin: `/admin/purchase-url`
- Attached to products with the `Purchasable` trait

## commerce

Selling products, with payment through Stripe. Needs [product](#product). See
[Building a shop](shop.html), then [Selling products](commerce.html) and
[Shop recipes](shop-recipes.html).

- Public: `/basket`, `/checkout`, `/order` and `/order/{reference}`
- Admin: `/admin/commerce`, `/admin/order`, `/admin/payment`, `/admin/voucher`, `/admin/vat-rate`, `/admin/currency` and `/admin/shop`
- Library: `Basket`, `Prices`, `Checkout` and `SalesReport`
- Config: `nina.commerce`
- Parts: guest checkout, several currencies, options, stock for each combination, vouchers, delivery, VAT, refunds and emails

## billing

Paid plans through Stripe, using Laravel Cashier, with allowances for each plan. See
[Plans and billing](billing.html).

- Public: `/pricing`
- Logged in: `POST /billing/checkout` and `POST /billing/portal`, both hosted by Stripe
- Library: `$user->limit('designs')`, `$user->hasAllowance()`, `$user->reserveUsage()`

## account

Lets people see and delete their own account. See [Users and access](users.html).

- Logged in: `/account`, which needs their password to close
- Site's view: `resources/views/account/show.blade.php`, in place of the plain default

## registration

Invitations through registration tokens, which can set a new user's level and categories.

- Admin: `/admin/registration-token`
- `nina.registration.mode` set to `open` also lets anyone register

See [Users and access](users.html).

## help

A ticket system for users, with comments, attachments and notifications.

- Logged in: `/help`, including `create`, `close` and `reopen`
- Admin: `/admin/help`
- Files: `nina.path.help`

## guide

A site's own help pages from its views. See [Templates and views](templates.html).

- Public: `/guide` and `/guide/{page}`
- Config: `nina.guide.pages`

## log

Records access, activity, addresses, categories and record views.

- Admin: `/admin/log`
- Which routes it covers: those with the `log` middleware
- Library: `MrJohnMain\Nina\Helpers\Log`
- `php artisan nina:prune-logs` removes old rows, using `nina.log.retention-days`

Choose a retention period that matches your privacy policy, as the default keeps them for ever.

## Always available

| Feature | Admin | What it does |
| --- | --- | --- |
| Users | `/admin/user` | Accounts, levels, parameters and permissions |
| Categories | `/admin/category` | Nested, with `content` and `registered` flags. Available when any content component is on |
| Tags | `/admin/tag/edit` | Tags for posts, articles and products |
| Settings | `/admin/setting` | Technical values, for super users |
| Information | `/admin/information` | Facts about the site, for super users |
| Search | `/admin/search` | Searches the admin area |
| Image modifiers | `/admin/image-modifier` | Overlays such as watermarks |
| QR codes | `/admin/qr` | Generates QR codes |
| Releases | `/admin/version/release` | Installs new versions, for mega users |
| Health | `/health` | JSON for monitoring. See [Operations](operations.html) |
| Cookie consent | | The banner, on by default. Set `COOKIE_CONSENT_ENABLED` |
| Sitemap | | `php artisan sitemap:generate` |
| Feeds | | RSS and Atom, in `config/feed.php` |
| Short links | `/admin/url` | Short addresses that redirect, at `/url/{code}`. See [Content](content.html) |
