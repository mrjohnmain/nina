# Selling products

Everything about the `commerce` component. To set one up from nothing, start with
[Building a shop](shop.html), and for complete examples see [Shop recipes](shop-recipes.html). For subscriptions, see [Plans and billing](billing.html).

## Settings

```php
// config/nina.php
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
```

| Key | What it does | Default |
| --- | --- | --- |
| `currency` | ISO code of the main currency, which every cost is entered in | `COMMERCE_CURRENCY`, then `GBP` |
| `prices-include-vat` | Whether the costs you enter include VAT. Customers always see prices with it | `true` |
| `track-stock` | Stops more being sold than there are | `true` |
| `guest-checkout` | Lets people buy without an account | `true` |
| `max-quantity` | The most of one thing in an order. A product with only one left, and nothing to choose, is never asked how many | `99` |
| `payment-minutes` | How long someone has to pay, while their stock is held. Stripe allows 30 minutes to a day | `60` |
| `countries` | Where orders can go, as code and name. Only asked for if there are several | United Kingdom |
| `delivery` | The ways of sending an order. Nothing is asked or charged if there are none | None |
| `delivery-vat` | Percentage of VAT on delivery | `0` |
| `low-stock` | How few are left before the sales page calls it low | `5` |
| `notifications` | The class for each email, or null to send nothing. See [Changing the emails](#changing-the-emails) | NINA's |

Each way of delivering can have:

| Key | What it does |
| --- | --- |
| `name` | What customers, orders and emails call it |
| `cost` | What it costs, in the main currency |
| `free-from` | Makes it free once this much is spent, after any discount |
| `countries` | Offers it only for these, as a list of codes. Everywhere if it has none |
| `not-with` | The name of a product field from [nina.json](nina-json.html), such as `collection_only`. Not offered while the basket holds a product with it ticked, for things too big to post |

`nina.sections.product`, `.commerce`, `.voucher` and `.shop` rename those parts of the site and admin area.

## Selling in several currencies

Add each one at `/admin/currency`, with its ISO code, symbol and exchange rate, which is how many of it one of
the main currency buys. Customers can then choose any active currency from the menu or the basket, and
everything is shown, charged, emailed and refunded in it.

- Rates do not change by themselves, so keep them up to date. An order keeps the rate it was placed at.
- Costs, delivery and vouchers are only ever entered in the main currency.
- A currency without a code is not offered. An older site's currencies start without one, other than the pound.
- Once used for an order, a currency's code cannot be changed, as refunds are counted in it.
- `BHD`, `ISK`, `JOD`, `KWD`, `OMR`, `TND` and `UGX` are refused, as Stripe counts them differently.
- Stripe converts what it pays out, unless the account has a bank account in that currency.

Change the main currency only before there are any orders, as costs are not converted with it.

## The catalogue

| On a product's form | What it does |
| --- | --- |
| Publish Date | Hides it until then |
| Active | Hides it altogether when off |
| Registered | Only people who have logged in can see or buy it |
| Featured | Includes it in `Product::featured()` |
| Attributes | Facts about it, such as what it is made of. Their types are shared, and those marked Highlight also show in listings |
| Options | What has to be chosen to buy it, such as a size |
| Related | Links it to others, both ways |
| Shop | Groups products, if there are any shops |

## Pricing products

- A product is not for sale if the least it could cost is 0. It is still shown, with no price or button. So one with a
  cost of 0 needs a cost on every option of at least one type.
- Give a product options to sell it in sizes, colours or both. Someone buying it chooses one of each type,
  and all of their choices are on the same line of the basket.
- An option with a cost is priced instead of the product, and one left at 0 costs the same. With several,
  each one's difference from the product is added up. So for a hat that costs £10, or £12 if it is large and
  £11.50 if it is red, a large red one is £13.50.
- Each option has its own quantity, and the product's is not used. The scarcest one chosen decides how many
  can be bought, and different lines share it.

### Stock for each combination

Counting each option cannot say that large red hats have run out while there are still other large ones and other
red ones. To count them separately:

1. Save the product with its options, then open it again.
2. On the Options tab, turn on **Count stock for each combination**.
3. Enter how many there are of each. Those left at 0 are sold out.

The options' own quantities are then not used. Once someone has chosen a size, the product's page rules out the
colours that size has run out of.

- It needs two or more kinds of option, and up to 200 combinations.
- A new option's combinations start at 0, so fill them in after adding one.
- Prices still come from the options.

Saving a product only changes the quantities you edited, so any sold while you had it open stay sold.

## VAT

Each product has a VAT rate, from `/admin/vat-rate`. Customers only ever see prices with VAT, and what it comes
to is shown under each total, on the order and in its emails.

- If `prices-include-vat` is on, VAT is worked out from within the cost. Otherwise it is added to it.
- A discount is shared between the lines in proportion, and VAT is only counted on what is left.
- A product with no rate has no VAT.
- Each line of an order keeps the rate it was sold at.

If you are not registered for VAT, give everything the 0% rate, and VAT is not mentioned anywhere.

## Vouchers

A voucher is a code that takes money off everything but delivery. Create them at `/admin/voucher`.

| Field | What it does |
| --- | --- |
| Code | What customers type, in capitals or not |
| Discount | A percentage, or an amount in the main currency, which is never more than is being spent |
| From, until | When it works. Leave either empty for no limit |
| Most orders | How many orders can use it, or 0 for any number |

A basket has one voucher at a time. An order uses it up as it is placed, and gives the use back if it is
not paid for or is cancelled. Deleting one leaves the orders that used it alone.

## What a customer does

| Address | What it does |
| --- | --- |
| A product's page | Shows the price, and adds to the basket |
| `/basket` | Changes quantities, and adds a voucher |
| `/checkout` | Asks for their details, addresses and delivery |
| Stripe's page | Takes the payment. No card details reach the site |
| `/order/{reference}` | The order, for its owner, or anyone with the signed link from its email |
| `/order` | Everything a logged in user has ordered |

A guest's basket lasts as long as their session, and joins their own basket if they log in. The basket is
kept until the order is paid for, so someone who gives up can carry on.

## How an order progresses

| Status | Meaning | Column |
| --- | --- | --- |
| Awaiting payment | On Stripe's page. Stock is held | |
| Processing payment | Finished, but paying by something slow such as a bank debit. The customer has been emailed | `ordered_at` |
| Paid | Ready to send. The customer and administrators have been emailed | `charged_at` |
| Shipped | Sent, and the customer emailed | `shipped_at` |
| Refunded | All of the money has been returned | |
| Cancelled | Given up on, run out of time, failed or cancelled. Stock and any voucher are given back | `cancelled_at` |

Stripe's webhook, the customer coming back and `php artisan nina:reconcile-orders` can each settle an order.
Whichever is first does it, and the others change nothing. The command runs every ten minutes, to catch
webhooks that were missed while a site was down.

## Seeing how it is going

![The sales page, with figures and charts compared with the period before](admin-sales.jpg)

`/admin/commerce` is where to start each day. It shows, for the last 7 or 30 days, 13 weeks or 12 months:

| Part | What it counts |
| --- | --- |
| Sales | Orders paid for and not cancelled, on the day they were paid for, less anything refunded since |
| Orders, average order, items sold | The same orders |
| Refunded | What has been returned on those orders |
| Checkouts finished | Of everyone who reached Stripe's page, how many paid or are paying by something slow |
| Best sellers | The ten products that sold most, by how many |
| Most popular | The ten whose pages were seen most, leaving out robots, with how many of each were sold |
| Lowest stock | The ten with least left now, wherever that is counted. See `low-stock` |
| Orders to send | Paid for and not sent, with the oldest first |
| Sales by currency | Only if there has been more than one |

A site can add [charts of its own](nina-json.html#charts) to it.

Each figure is compared with the same length of time before. All money is in the main currency, at the rate each
order was placed at. Days follow `app.timezone`. Page views come from the `log_views` table, which
`nina:prune-logs` clears, so keep `nina.log.retention-days` longer than the time you want to look back over.

## Looking after orders

![An order, with what was bought, its payment and a form to refund it](admin-order.jpg)

| Admin page | What it does |
| --- | --- |
| `/admin/order` | Every order. The menu counts those paid for but not sent |
| `/admin/order/{id}` | One order, with buttons to ship, cancel and refund it |
| `/admin/payment` | Every payment |
| `/admin/voucher` | Discount codes, by amount or percentage, with dates and a limit on uses |
| `/admin/vat-rate`, `/admin/currency`, `/admin/shop` | The records behind them |

- **Cancelling** a paid order first returns all of the money, and does nothing if Stripe refuses.
  A shipped order can only be refunded.
- **Refunding** can return part of a payment, and more than once. It does not put stock back.
- A refund made in Stripe's dashboard is recorded and emailed too.
- **Mark as paid** is for an order your own code created, and takes no money. Orders from the checkout do not have it, as
  they are either paid for through Stripe or cancelled. See [Take payment in person](shop-recipes.html#take-payment-in-person).

An order copies its prices, VAT, names and addresses, so later changes to a product or an account leave it
alone. Orders are kept when an account closes, as they may be needed for tax.

## Changing how it looks

Replace a whole page with a view of the same name in the site, or one part of it with
`php artisan nina:view NAME`. A part is the better choice, as the rest then gains NINA's improvements. See
[Templates and views](templates.html).

| Page | In the site | Its parts |
| --- | --- | --- |
| A product | `product/show` | `common.embed.product.price`, `.buy` and `.option.select` |
| Products | `product/index` | `common.embed.product` |
| The basket | `basket/index` | `basket.item`, `basket.voucher`, `checkout.totals` |
| The checkout | `checkout/index` | `checkout.customer`, `.address`, `.delivery`, `.parameters`, `.extra`, `.summary`, `.totals` |
| An order | `order/show` | `order.status`, `.details`, `.addresses`, `.parameters`, `.extra` |
| Orders | `order/index` | |
| The menu | `common/menu` | `common.nav.basket`, `common.nav.currency` |

A site that already has its own product page or menu needs these adding to it:

```blade
@include('nina::common.embed.product.buy')      {{-- The price, options and button --}}
@include('nina::common.embed.product.price')    {{-- The price alone, for a listing --}}
@include('nina::common.nav.basket')
@include('nina::common.nav.currency')
```

Everything works without JavaScript. With it, the price follows the options chosen and the total follows the
delivery. Keep the `product-*`, `checkout-*`, `order-total*` and `currency-form` classes, and the `data-`
attributes beside them, for that to carry on in your own version.

## Changing the emails

| Sent when | Template | Key in `notifications` |
| --- | --- | --- |
| An order is paid for | `email/order/confirmation` | `confirmation` |
| A slow payment is on its way | `email/order/processing` | `processing` |
| It is sent | `email/order/shipped` | `shipped` |
| It is cancelled, or a slow payment fails | `email/order/cancelled` | `cancelled` |
| Money is returned | `email/order/refunded` | `refunded` |
| An order is paid for, to [whoever is notified](users.html#who-to-notify) | `email/order/admin` | `admin` |

They are sent during the request unless `QUEUE_CONNECTION_NOTIFICATION` says otherwise. Put your own at that path in
`resources/views`, or copy NINA's with `nina:view email.order.confirmation`. They share
`email.order.items`, which can only be replaced with `nina:view`. Print anything a customer typed with `{{ $order->plain($order->name) }}`, so
that it cannot become a link.

To change more than the words, extend NINA's class and name it in the config:

```php
'commerce' => ['notifications' => [
    'confirmation' => \App\Notifications\OrderConfirmation::class,
    'shipped' => null,
]],
```

## Asking for more at the checkout

Add it to orders in [nina.json](nina-json.html#fields-on-orders), with `"checkout": true`. NINA then asks for it, checks it,
and shows it on the order, in its emails and in the admin area. See
[Ask for a gift message](shop-recipes.html#ask-for-a-gift-message).

For anything else, `checkout.extra` is an empty part of the form and `order.extra` an empty part of the customer's page,
and extending `MrJohnMain\Nina\Http\Requests\Checkout` checks and saves what is sent.

## Changing how it works

| Bind your own class for | To change |
| --- | --- |
| `MrJohnMain\Nina\Library\OrderTotals` | How orders add up, such as `deliveryCost()` by weight |
| `MrJohnMain\Nina\Library\Checkout` | What happens at each step |
| `MrJohnMain\Nina\Library\SalesReport` | What the sales page counts |
| `MrJohnMain\Nina\Library\StripePayments` | What is sent to Stripe, and in `client()`, which account |

Bind them in `register()` in `app/Providers/AppServiceProvider.php`.
[Charge for delivery by weight](shop-recipes.html#charge-for-delivery-by-weight) is an example.

Or listen for what happens. Each event has the `$order`, and `Refunded` also has the `$amount`:

```php
// boot() in app/Providers/AppServiceProvider.php
use Illuminate\Support\Facades\Event;
use MrJohnMain\Nina\Events\Order\Paid;

Event::listen(Paid::class, fn (Paid $event) => app(Warehouse::class)->send($event->order));
```

There are `Processing`, `Paid`, `Shipped`, `Cancelled` and `Refunded`. An exception in a listener is
reported, and does not undo the payment. [Send orders to a warehouse](shop-recipes.html#send-orders-to-a-warehouse) says
when each happens, and how to use a queue.

## Using it from code

```php
use MrJohnMain\Nina\Library\Basket;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Library\Prices;
use MrJohnMain\Nina\Library\SalesReport;

Basket::current();                       // The visitor's basket, or null
Basket::add($product, $options, 2);      // Throws CheckoutException if it cannot be bought

$product->optionGroups();                // Each type's options, one of which has to be chosen
$product->priceFor($options);            // Including VAT, in the visitor's currency
$product->stockFor($options);            // Null if stock is not tracked
$product->combinationOf($options);       // Its ProductCombination, if it counts them

Prices::currency();                      // The visitor's currency
Prices::display($price);                 // Such as £12.50
$order->display($order->cost);           // In the order's own currency

$checkout = app(Checkout::class);
$checkout->ship($order);
$checkout->cancel($order);
$checkout->refund($payment, 5.00);       // Or everything, with no amount

app(SalesReport::class, ['range' => '12-months'])->figures();   // What the sales page shows, as [now, before]
```

`Basket`, `Prices` and `Product` need no `use` in a view, where they are these libraries and not the models of the same
name. `Basket::add()` and the checkout throw a
`CheckoutException`, whose message is written to be shown to people.

### The records

| Model | What it is | Worth knowing |
| --- | --- | --- |
| `Product` | Something for sale | `options()`, `combinations()`, `vatRate()`, `shop()` |
| `ProductOption` | One choice, such as large | `optionType()`, `value()`, `name` such as Size: Large |
| `Basket`, `BasketItem` | What someone has chosen | `totals()`, and an item's `problem` says why it cannot be bought |
| `Order` | A sale, with copies of its names, prices and addresses | `status`, `url`, `items()`, `payments()`, and `complete()`, `charged()`, `shipped()`, `cancelled()` and `new()` to find them |
| `OrderItem` | A line of one | `options()`, `product()`, `shop()` |
| `Payment` | Money for one, through Stripe or not | `status`, `refunded` |
| `Voucher`, `Currency`, `VatRate`, `Shop` | What they say | `Voucher::findByCode()`, `Currency::main()` |

They are in `MrJohnMain\Nina\Models`, and their columns are in the [table reference](reference-tables.html).

### From a script

Every basket request can answer with JSON. See
[Use the basket from JavaScript](shop-recipes.html#use-the-basket-from-javascript).

## What it does not do

- **Pay several sellers.** A shop only groups products, and all of the money goes to one Stripe account. Each
  line of an order does record its shop, so past sales can be told apart if that changes. Giving shops their
  own accounts would mean choosing the account in `StripePayments::client()`, splitting an order between
  shops, and checking webhooks from each.
- **Charge for delivery by weight**, unless a site [adds it](shop-recipes.html#charge-for-delivery-by-weight).
- **Sale prices.** There is no "was" price, or price that starts and ends by itself.
- **Vouchers for one person or product.** They are for anyone with the code, on the whole order.
- **Orders by telephone.** There is no form in the admin area to enter one.
- **Returns that customers start themselves.**
- **Fetch exchange rates.** They are entered by hand.
