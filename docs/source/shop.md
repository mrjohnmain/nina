# Building a shop

This goes from an empty directory to a shop taking payments. What each part does in full is in
[Selling products](commerce.html).

## What you get

People browse products, choose options such as a size and a colour, and pay in a choice of currencies on a page
hosted by Stripe, with or without an account. You see sales, orders, payments and stock in the admin area, and
send, cancel and refund orders there. Everyone is emailed at each step. None of it needs any code, and
all of it can be changed.

## 1. Create the site

```bash
php nina/bin/nina-new myshop \
    --name="My Shop" \
    --url=http://myshop \
    --components=product,commerce,text,page \
    --admin=you@example.com
```

| Component | Why a shop needs it |
| --- | --- |
| `product` | What you are selling. `commerce` does not work without it |
| `commerce` | The basket, checkout, orders and payments |
| `text`, `page` | Wording for the pages around them, such as your delivery and returns policy |
| `registration` | Only to invite people. To let anyone have an account, set `nina.registration.mode` to `open`, which does not need this |
| `account` | Lets people close their accounts. Their orders are kept, for tax |

For a site you already have, use `php artisan nina:component product --enable` and then the same for `commerce`,
followed by `php artisan migrate:data` for the usual VAT rates.

## 2. Say how it sells

Put only what differs from the [defaults](commerce.html#settings) in `config/nina.php`:

```php
return [
    'commerce' => [
        'currency' => 'GBP',
        'prices-include-vat' => true,
        'countries' => ['GB' => 'United Kingdom', 'IE' => 'Ireland'],
        'delivery' => [
            'post' => ['name' => 'Royal Mail', 'cost' => 3.95, 'free-from' => 50],
            'collect' => ['name' => 'Collect in person', 'cost' => 0],
        ],
        'delivery-vat' => 20,
    ],
];
```

Choose the currency before you take any orders, as costs are not converted if it changes.

## 3. Add what you are selling

Log in at `/admin`, with the password that `nina-new` showed you.

1. **VAT Rates** are under Shop. The usual ones are there already.
2. **Categories**, under Content, if you want them. Turn on Products for those that are for products.
3. **Option Types**, under Shop, if anything comes in sizes or colours. Add a type such as Size, with values such as Small and
   Large. Types are shared by every product.
4. **Products**, under Shop. Give each a name, description, cost, quantity and VAT rate, and turn on Active. Add each size and
   colour it comes in under Options, which can have images of their own. The product's are under Images.

![A product's form, with an option open](admin-product.jpg)

A product only has a price and a button once it is active, its publish date has come and it costs something. See
[Pricing products](commerce.html#pricing-products) for how options change the price, and
[Stock for each combination](commerce.html#stock-for-each-combination) to count large red ones apart from small
blue ones.

To load many products at once, use a [data migration](extending.html). Creating them in code works the same way:

```php
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductOptionType;
use MrJohnMain\Nina\Models\VatRate;

$size = ProductOptionType::create(['name' => 'Size', 'reference' => 'size', 'active' => true]);
$large = $size->values()->create(['name' => 'Large', 'reference' => 'large', 'active' => true]);

$hat = Product::create([
    'name' => 'Hat',
    'reference' => 'hat',
    'cost' => 10,
    'quantity' => 20,
    'vat_rate_id' => VatRate::where('value', 20)->value('id'),
    'active' => true,
]);

$hat->options()->create([
    'product_option_type_id' => $size->id,
    'product_option_type_value_id' => $large->id,
    'cost' => 12,
    'quantity' => 5,
    'active' => true,
]);
```

## 4. Sell in other currencies

Optional. Add each at `/admin/currency` with its code, symbol and exchange rate, and a choice appears in the menu and
basket. See [Selling in several currencies](commerce.html#selling-in-several-currencies).

## 5. Make it look like yours

Every page works as it is, in your site's layout and colours. The [layout](templates.html) and
[styles](frontend.html) are the places to begin. After that, replace as little as you can:

```bash
php artisan nina:view --list=checkout       # Find a part
php artisan nina:view checkout.summary      # Copy it into the site, to change
```

[Changing how it looks](commerce.html#changing-how-it-looks) lists every part of every page, and
[Changing the emails](commerce.html#changing-the-emails) every email. For the wording beside the basket, edit the
Site Text called Basket Listing.

Link to `/product` from your menu or home page, or list some there:

```blade
@foreach(Product::featured(4) as $product)
    @include('nina::common.embed.product')
@endforeach
```

## 6. Take payments

You need a [Stripe](https://stripe.com) account. Start with its test keys, which take no real money.

1. Put its keys in `.env`, as `STRIPE_KEY` and `STRIPE_SECRET`.
2. Run `php artisan cashier:webhook` on the site itself, at an address Stripe can reach. It creates the webhook
   Stripe uses to say what has been paid, with the events this site needs.
3. Copy the webhook's signing secret from Stripe's dashboard to `STRIPE_WEBHOOK_SECRET`.
4. Run `php artisan config:clear`.

Nobody can pay until both Stripe secrets are set. Without the webhook secret, anyone could claim to have
paid, so webhooks are ignored.

If you would rather make the webhook in Stripe's dashboard, send it to `/stripe/webhook` with these events:

- `checkout.session.completed`
- `checkout.session.async_payment_succeeded`
- `checkout.session.async_payment_failed`
- `checkout.session.expired`
- `charge.refunded`

A site that already has a webhook for `billing` needs them added to it.

## 7. Try it out

Use Stripe's test keys, and forward its webhooks to your machine with
[its command line tool](https://docs.stripe.com/stripe-cli):

```bash
stripe listen --forward-to mysite.test/stripe/webhook
```

It prints a signing secret to use as `STRIPE_WEBHOOK_SECRET` meanwhile. Pay with card `4242 4242 4242 4242`,
any future date and any three digits.

To click through a shop with no Stripe account at all, NINA has a pretend one, with a page in place of Stripe's
and a mailbox. It only needs the assets of a site that has been built:

```bash
cd ../nina && composer install
php tests/browser/shop-server.php ../mysite/public/build
```

It is at `http://127.0.0.1:8123/product`, with everything it would have emailed at `/pretend/mail`. Log in as
`admin@example.invalid` or `customer@example.invalid`, with the password `correct-password`. It has a year of pretend
orders for `/admin/commerce` to show. It needs a NINA checkout, as it is not in releases.

Go all the way through at least once as a customer:

| Do this | And check that |
| --- | --- |
| Buy something as a guest | The order says Paid, and you and the administrator are emailed |
| Start paying, then go back | The basket is still there, and the stock has returned |
| Pay with `4000 0000 0000 9995` | Stripe says the card has insufficient funds, and there is no paid order |
| Send the order at `/admin/order` | The customer is emailed |
| Refund part of it | Stripe's dashboard shows the refund, and the customer is emailed |

## 8. Go live

- Set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL`, which links in emails use. See [Operations](operations.html).
- Swap Stripe's test keys for its live ones, and **make the webhook again**, as test and live have their own.
- Set `MAIL_MAILER` and `MAIL_FROM_ADDRESS`, so that confirmations are sent and arrive.
- Add `schedule:run` to the crontab. Without it, stock is not returned when a webhook is missed.
- Choose who is told about orders, with **Notifications** on an administrator's user form. Otherwise it is every
  administrator. See [Users](users.html#who-to-notify).
- Write your delivery, returns and privacy pages, and link to them.
- Set `NINA_CSP`, if you can. See [Security](security.html).
- Run `php artisan nina:doctor`, and buy something real and refund it.

## Day to day

`/admin/commerce` shows [how it is going](commerce.html#seeing-how-it-is-going): sales, what is popular, what is
running out and what needs sending. [Looking after orders](commerce.html#looking-after-orders) covers the rest.

## Going further

| To | Read |
| --- | --- |
| Charge for delivery by country or weight | [Shop recipes](shop-recipes.html#charge-for-delivery-by-country) |
| Ask for a gift message, or anything else | [Shop recipes](shop-recipes.html#ask-for-a-gift-message) |
| Give customers a tracking number | [Shop recipes](shop-recipes.html#give-customers-a-tracking-number) |
| Add your own admin pages and charts | [nina.json](nina-json.html) |
| Tell a warehouse or accounts package about each order | [Shop recipes](shop-recipes.html#send-orders-to-a-warehouse) |
| Import products from an old shop | [Shop recipes](shop-recipes.html#import-many-products) |
| Run a sale, give a discount or handle a return | [Shop recipes](shop-recipes.html#run-a-sale) |
| Show products on your own pages, or use the basket from a script | [Shop recipes](shop-recipes.html#show-products-on-your-own-pages) |
| Put your logo in emails | [Shop recipes](shop-recipes.html#put-your-logo-in-emails) |
| Write tests | [Shop recipes](shop-recipes.html#test-your-shop) |
| Know what it cannot do | [Selling products](commerce.html#what-it-does-not-do) |
| Fix something | [Troubleshooting](troubleshooting.html#selling) |
