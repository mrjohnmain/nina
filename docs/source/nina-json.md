# nina.json

A file in the site's root, for adding to the admin area. It needs no code for new fields and permissions, and very
little for new pages and charts.

**The admin area is the same on every site.** A site adds to it here, and cannot change NINA's own pages: copies of
admin views in `resources/views/vendor/nina` are ignored, as are copies of any other view while an admin page is using it.

```json
{
    "parameters": {},
    "permissions": {},
    "admin": {
        "pages": {},
        "charts": {}
    }
}
```

`php artisan nina:doctor` says what is wrong with it, such as a page whose view does not exist. Changes take effect at once.

## Fields on records

Each field appears on the record's form, is checked when it is saved, and needs no migration:

```json
{
    "parameters": {
        "product": {
            "weight": { "name": "Weight in kg", "type": "number" },
            "care": {
                "name": "How to wash it",
                "type": "select",
                "options": { "hand": "By hand", "cool": "In a cool wash" },
                "help": "Shown on the label"
            }
        },
        "user": {
            "max_designs": { "name": "Max Number of Designs", "type": "number" }
        }
    }
}
```

Records that can have them are `article`, `calendar`, `category`, `faq`, `gallery`, `link`, `order`, `page`, `post`,
`product`, `shop`, `user` and `voucher`.

| Key | What it does |
| --- | --- |
| `name` | Its label |
| `type` | `text`, `textarea`, `number`, `email`, `url`, `date`, `select` or `checkbox` |
| `required` | Whether it has to be filled in. Not, unless it is `true` |
| `options` | What a `select` offers, as value and name |
| `input_source` | For options from your own code instead, as `App\\Fields::washes`. It is given the record |
| `default` | What it is until someone changes it |
| `help` | A line under it |
| `checkout` | On an `order`, asks the customer for it at the checkout. See below |
| `customer` | On an `order`, shows it to the customer once someone has filled it in |
| `filter` | On a `product`, `post` or `article`, lets visitors narrow their listings by it. See below |

```php
$product->getParameterValue('weight');    // Null if it has not been filled in
$product->setParameter('weight', 2.5);

MrJohnMain\Nina\Library\Parameter::shown($product);   // Those filled in, as ['How to wash it' => 'By hand']
```

Values are stored as text, up to 255 characters, or 5,000 for a `textarea`. Only administrators' changes are saved, and
not authors'. Deleting a field from here leaves its values alone.

### Filtering listings

A field with `"filter": true` narrows listings of its records, through `filter[key][]=value` in the address. Several values of
one field widen it, and each field narrows it further. Show the form for them with:

```blade
@include('nina::common.embed.filters', ['type' => 'product', 'category' => $base_category ?? null])
```

Each field is a list of choices to tick, offered only if the records being listed have more than one value for it, in the
order a `select` gives its options, or numbers by size. The Filter button applies them, and each listing remembers its own
until it is filtered again, so they last while someone looks around. Clear forgets them.

On a record's own page, `nina::common.embed.filters-note` says what the listings it is in were filtered by, whether it is
in the filtered list, and links back to it:

```blade
@include('nina::common.embed.filters-note', ['record' => $product])
```

### Fields on orders

An order's fields are on its page in the admin area.

```json
{
    "parameters": {
        "order": {
            "gift_message": { "name": "Gift message", "type": "textarea", "checkout": true },
            "tracking": { "name": "Tracking number", "type": "text", "customer": true },
            "packed_by": { "name": "Packed by", "type": "text" }
        }
    }
}
```

| | Asked at the checkout | On the customer's order and emails | In the admin area |
| --- | --- | --- | --- |
| `"checkout": true` | Yes | Yes | Yes |
| `"customer": true` | No | Yes, once filled in | Yes |
| Neither | No | No | Yes |

A tracking number saved before the order is marked as shipped is in the email that says so.

## Permissions

Named abilities, apart from levels, which are ticked for each person on their user form:

```json
{
    "permissions": {
        "run_workshop": "Can run the workshop"
    },
    "permission_groups": {
        "Workshop": { "order_wood": "Can order wood" }
    }
}
```

```php
$user->hasPermission('run_workshop');
\MrJohnMain\Nina\Library\Permission::usersWithPermission('run_workshop');
```

They let someone do something in your own code, or see your own pages. They do not change who can use NINA's.

## Pages

A page needs a view, which holds only its contents. NINA puts the admin area's layout, heading and menu around it:

```json
{
    "admin": {
        "pages": {
            "workshop": {
                "name": "Workshop",
                "icon": "hammer",
                "section": "Making",
                "view": "admin.workshop",
                "data": "App\\Admin\\Workshop"
            }
        }
    }
}
```

```blade
{{-- resources/views/admin/workshop.blade.php --}}
<p>{{ $waiting }} orders are waiting to be made.</p>
```

```php
namespace App\Admin;

use MrJohnMain\Nina\Models\Order;

class Workshop
{
    // What comes back is what the view is given
    public function __invoke()
    {
        return ['waiting' => Order::new()->count()];
    }
}
```

It is at `/admin/site/workshop`, and in the menu.

| Key | What it does |
| --- | --- |
| `name` | What the menu and heading call it |
| `view` | Its contents |
| `data` | A class with `__invoke()`, or `Class::method`, which returns an array for the view. Ask for anything from the container in its arguments |
| `route` | In place of `view`, the name of a route of your own. See below |
| `section` | The area it goes in. `Shop`, `Content`, `People` and `Site` are NINA's, and anything else makes an area of its own, which several pages can share. Otherwise it is This Site |
| `icon` | A [Font Awesome](https://fontawesome.com/search?ic=free) solid icon, without its `fa-`, for an area of its own |
| `level` | Who can use it: `author`, `admin`, `super` or `mega`. Otherwise it is `admin` |
| `permission` | Also needs them to have this permission |

### Pages with forms, or several screens

Write ordinary routes and controllers, and give the menu the route to start from:

```php
// routes/web.php
Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin', 'as' => 'admin.'], function() {
    Route::resource('batch', Admin\BatchController::class)->only(['index', 'store']);
});
```

```json
{
    "admin": {
        "pages": {
            "batches": { "name": "Batches", "icon": "boxes-stacked", "section": "Making", "route": "admin.batch.index" }
        }
    }
}
```

Their views extend `nina::layouts.admin` and fill its `content` section. The layout shows `$title` as the heading, and puts a
`sidebar-actions` section beside it, for buttons. The middleware decides who can use them. `level` and `permission` here
only decide who sees the link. Choose addresses that are not NINA's, which are in the [route reference](reference-routes.html).

## Charts

Adds to the dashboard, or to the [sales page](commerce.html#seeing-how-it-is-going):

```json
{
    "admin": {
        "charts": {
            "vouchers": {
                "name": "Orders using a voucher",
                "on": "sales",
                "type": "bars",
                "source": "App\\Charts\\Vouchers"
            },
            "customers": { "name": "Customers", "on": "dashboard", "type": "figure", "source": "App\\Charts\\Vouchers::customers" }
        }
    }
}
```

```php
namespace App\Charts;

use MrJohnMain\Nina\Library\SalesReport;
use MrJohnMain\Nina\Models\Order;

class Vouchers
{
    // On the sales page, $report has the dates being shown
    public function __invoke(SalesReport $report)
    {
        return Order::charged()
            ->whereNull('cancelled_at')
            ->whereNotNull('voucher_id')
            ->whereBetween('charged_at', [$report->from, $report->to])
            ->with('voucher')
            ->get()
            ->countBy('voucher.name')
            ->sortDesc()
            ->map(fn($count, $name) => ['label' => $name, 'value' => $count, 'shown' => $count . ' used'])
            ->values();
    }

    public static function customers()
    {
        return Order::charged()->distinct()->count('email');
    }
}
```

| Key | What it does |
| --- | --- |
| `name` | Its heading |
| `on` | `dashboard` or `sales`. Otherwise it is the dashboard |
| `type` | `bars` to compare things, `columns` for change over time, or `figure` for one number. Otherwise it is bars |
| `source` | A class with `__invoke()`, or `Class::method`, which returns what to show |
| `prefix` | For `columns`, goes before the numbers on the axis, such as `£` |

`bars` and `columns` want a list of marks:

| Key | What it is |
| --- | --- |
| `label` | What it is for, such as a name or a day |
| `value` | A number, which sets its size |
| `shown` | How to write the value. Otherwise it is the number |
| `note` | More about it. Optional |
| `url` | Where a bar's label leads. Optional |

A `figure` is a number or some text. To compare it with the time before, return
`['shown' => '42', 'figure' => [42, 38]]`.

NINA draws them, so they match its own, work on a telephone and can be read as a table. If your code fails, the chart says
that it could not be shown, the reason goes to the site's log, and the rest of the page carries on.

For a chart on a page of your own, include `nina::admin.commerce.chart.bars` or `.columns` with a `name` and a collection of
`marks`, each with a `label`, `value` and `shown`, and a `note` if there is more to say. Bars can have a `url`, and columns
take a `prefix`.
