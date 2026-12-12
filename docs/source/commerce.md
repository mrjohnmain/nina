# Plans and billing

NINA has two separate ways of charging. Most sites want the first.

| | `billing` | `commerce` |
| --- | --- | --- |
| For | Subscriptions | Selling items directly |
| Payment | Stripe, through Laravel Cashier | **Not connected**: charging only records a date, and moves no money |
| Parts | Plans, allowances, Stripe checkout and portal | Basket, orders, payments, VAT and currencies |

## Plans

A plan is a name, a price and limits, and works with or without Stripe. Everyone is on the free plan
until paying.

```php
// config/nina.php
'plans' => [
    'free' => [
        'name' => 'Free',
        'price' => 0,
        'limits' => [
            'designs' => 3,
            'exports_per_month' => 10,
        ],
    ],
    'pro' => [
        'name' => 'Pro',
        'price' => 5,
        'stripe_price' => env('STRIPE_PRICE'),
        'limits' => [
            'designs' => 100,
            'exports_per_month' => null,   // No limit
        ],
        'priority' => true,                // Background tasks use the priority queue
    ],
],
'billing' => [
    'free-plan' => 'free',
    'paid-plan' => 'pro',
    'limit-overrides' => ['designs' => 'max_designs'],
],
```

The displayed `price` is only for display. What people pay is set by the Stripe price, so keep the two
in step.

## Using limits

Enforce them in the site's controllers.

```php
$user->plan();                          // The plan's array
$user->onPaidPlan();
$user->onGracePeriod();
$user->limit('designs');                // A number, or null for no limit
```

For something done repeatedly, count it against a monthly allowance:

```php
$limit = $user->limit('exports_per_month');

$user->hasAllowance('export', $limit);  // Can they do it?
$user->usedThisMonth('export');         // How many so far?

// Records it, locked so that two requests at once cannot both take the last one
if (! $user->reserveUsage('export', $limit)) {
    return back()->withError('You have used this month\'s exports.');
}
```

`limit-overrides` lets an admin give one person a different limit, through a
[parameter](users.html) of that name.

## Taking payments

1. Turn on the `billing` component, which adds its tables.
2. Set `STRIPE_KEY`, `STRIPE_SECRET` and `STRIPE_WEBHOOK_SECRET`.
3. Set `stripe_price` on the paid plan.
4. Point a Stripe webhook at Cashier's `/stripe/webhook`.

`php artisan nina:doctor` warns if any of these is missing, and paid plans are not offered until
they are all set.

| Address | What it does |
| --- | --- |
| `/pricing` | Shows the plans. Replace it with `resources/views/pricing/index.blade.php` |
| `POST /billing/checkout` | Starts paying on a Stripe page. Needs a confirmed email address |
| `POST /billing/portal` | Manages a subscription on a Stripe page |

When an account closes, the subscription is cancelled at once. On a site without `billing`, Stripe's
webhook route is not registered at all.

## Commerce

The `commerce` component holds records for selling directly.

| Record | Admin |
| --- | --- |
| Orders, with items | `/admin/order` |
| Payments | `/admin/payment` |
| VAT rates | `/admin/vat-rate`, with default rates from `migrate:data` |
| Currencies | `/admin/currency` |
| Shops, vouchers | Models and tables only |

The public side has a basket at `/basket` and a checkout page at `/checkout`, which only displays the
basket. To take money, add a payment provider and override `checkout` in the site. See
[Routing](routing.html) and [Templates and views](templates.html).
