# Shop recipes

Complete answers to what shops most often need. Each builds on [Building a shop](shop.html), and the PHP here is
run by NINA's own tests. Anything that says it goes in `register()` goes in a method of that name in
`app/Providers/AppServiceProvider.php`, beside the `boot()` it starts with.

## Ask for a gift message

In `nina.json`:

```json
{
    "parameters": {
        "order": {
            "gift_message": { "name": "Gift message", "type": "textarea", "checkout": true, "help": "We will write it on a card" }
        }
    }
}
```

That is all. It is asked for at the checkout, and is then on the order, in its emails and in the admin area. Add
`"required": true` if it has to be filled in. See [Fields on orders](nina-json.html#fields-on-orders).

## Give customers a tracking number

```json
{
    "parameters": {
        "order": {
            "tracking": { "name": "Tracking number", "type": "text", "customer": true }
        }
    }
}
```

Fill it in on the order's page in the admin area, and then mark the order as shipped. It is in the email that is sent, and
on the customer's order. From code, use `$order->setParameter('tracking', $number)` before
`app(\MrJohnMain\Nina\Library\Checkout::class)->ship($order)`.

## Charge for delivery by country

No code is needed. Give each way of sending an order the countries it goes to, and only those that fit are offered:

```php
// config/nina.php
return ['commerce' => [
    'countries' => ['GB' => 'United Kingdom', 'IE' => 'Ireland', 'FR' => 'France'],
    'delivery' => [
        'uk' => ['name' => 'Royal Mail', 'cost' => 3.95, 'countries' => ['GB']],
        'europe' => ['name' => 'Airmail', 'cost' => 12, 'countries' => ['IE', 'FR']],
        'collect' => ['name' => 'Collect in person', 'cost' => 0],
    ],
]];
```

## Charge for delivery by weight

**1. Give products a weight**, which adds it to their form, in [nina.json](nina-json.html):

```json
{
    "parameters": {
        "product": {
            "weight": { "name": "Weight in kg", "type": "number", "required": false }
        }
    }
}
```

**2. Say what it costs.** Anything you add to a delivery method reaches your code:

```php
// config/nina.php
return ['commerce' => ['delivery' => [
    'post' => ['name' => 'Royal Mail', 'cost' => 3, 'per-kg' => 1.5, 'free-from' => 100],
    'collect' => ['name' => 'Collect in person', 'cost' => 0],
]]];
```

**3. Add it up**, in `app/Library/OrderTotals.php`. What comes back is in the smallest unit of the customer's currency,
such as pence, and `$this->items` are the lines of their basket:

```php
namespace App\Library;

use MrJohnMain\Nina\Library\Prices;

class OrderTotals extends \MrJohnMain\Nina\Library\OrderTotals
{
    protected function deliveryCost(array $method, $spent)
    {
        $cost = parent::deliveryCost($method, $spent);

        // Free once enough has been spent, or not priced by weight
        if(!$cost || empty($method['per-kg'])) {
            return $cost;
        }

        $weight = $this->items->sum(fn($item) => $item->quantity * (float) $item->product->getParameterValue('weight'));
        $extra = self::withVat($method['per-kg'] * $weight, config('nina.commerce.delivery-vat'));

        return $cost + Prices::convert($extra, $this->currency);
    }
}
```

```php
// register()
$this->app->bind(\MrJohnMain\Nina\Library\OrderTotals::class, \App\Library\OrderTotals::class);
```

The checkout, order, emails and Stripe all use it. Keep the constructor's parameters if you override that, as they are
passed by name. It does not know the customer's country, so use [the methods' own](#charge-for-delivery-by-country) for that.

## Send orders to a warehouse

**1. A listener**, in `app/Listeners/SendToWarehouse.php`:

```php
namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Http;
use MrJohnMain\Nina\Events\Order\Paid;

class SendToWarehouse implements ShouldQueue
{
    public $tries = 5;

    public $backoff = 60;

    public function handle(Paid $event)
    {
        $order = $event->order;

        Http::withToken(config('services.warehouse.token'))->post('https://warehouse.example/orders', [
            'reference' => $order->reference,
            'name' => $order->name,
            'address' => $order->delivery_address,
            'lines' => $order->items->map(fn($item) => [
                'sku' => $item->product->reference,
                'name' => $item->name,
                'quantity' => $item->quantity,
            ])->all(),
        ])->throw();
    }
}
```

**2. Connect it.** Listeners are not found by themselves on a NINA site:

```php
// boot()
\Illuminate\Support\Facades\Event::listen(\MrJohnMain\Nina\Events\Order\Paid::class, \App\Listeners\SendToWarehouse::class);
```

**3. Give it a queue.** Everything runs during the request until you say otherwise. Set
`QUEUE_CONNECTION=database`, create its table with `php artisan make:queue-table` and `php artisan migrate`, and keep
`php artisan queue:work` running. Without a queue, a failure is reported and not tried again. Order emails have a
setting of their own, `QUEUE_CONNECTION_NOTIFICATION`.

To tell the site that something has been sent, call `app(\MrJohnMain\Nina\Library\Checkout::class)->ship($order)`,
which emails the customer.

| Event | When it happens |
| --- | --- |
| `Processing` | The customer has finished, and a slow payment is on its way |
| `Paid` | Once for each order, when its money has arrived |
| `Shipped` | It is marked as shipped |
| `Refunded` | Some or all of it is returned. `$event->amount` is in pounds rather than pence, in the order's currency |
| `Cancelled` | An order the customer finished is cancelled or its slow payment fails. Cancelling a paid order refunds it and is only this, not `Refunded` too |

A checkout that is given up on, or runs out of time, has no event.

## Import many products

In a command, or a [data migration](extending.html). This takes rows from your old shop and can be run again, as it
finds each product by its reference:

```php
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use MrJohnMain\Nina\Models\Category;
use MrJohnMain\Nina\Models\Image;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductCombination;
use MrJohnMain\Nina\Models\ProductOptionType;

// Finds or creates an option such as Size: Large on a product
$option = function($product, $type, $value) {
    $type = ProductOptionType::firstOrCreate(['reference' => Str::slug($type)], ['name' => $type, 'active' => true]);
    $value = $type->values()->firstOrCreate(['reference' => Str::slug($value)], ['name' => $value, 'active' => true]);

    return $product->options()->firstOrCreate(['product_option_type_id' => $type->id, 'product_option_type_value_id' => $value->id], ['active' => true]);
};

foreach($rows as $row) {
    $product = Product::firstOrNew(['reference' => $row['sku']]);
    $product->fill(['name' => $row['name'], 'content' => $row['description'], 'cost' => $row['price'], 'vat_rate_id' => $vat_rate_id, 'active' => true, 'combination_stock' => true])->save();

    $category = Category::firstOrCreate(['reference' => Str::slug($row['category'])], ['name' => $row['category'], 'product' => true, 'active' => true]);
    $product->categories()->syncWithoutDetaching([$category->id]);

    foreach($row['stock'] as [$size, $colour, $quantity]) {
        $options = [$option($product, 'Size', $size), $option($product, 'Colour', $colour)];

        $product->combinations()->updateOrCreate(['options' => ProductCombination::key($options)], ['quantity' => $quantity]);
    }

    if($row['picture'] && $product->images()->doesntExist()) {
        // NINA moves the file from here to where it is kept, so give it a copy
        $name = basename($row['picture']);
        File::ensureDirectoryExists(config('nina.path.image.upload.product'));
        File::ensureDirectoryExists(config('nina.path.image.full.product'));
        File::copy($row['picture'], config('nina.path.image.upload.product') . '/' . $name);

        $image = new Image();
        $image->type = 'product';
        $image->new_filename = $name;
        $product->images()->save($image);
    }
}
```

Then run `php artisan cache:run`, as a category is only listed once its products have been counted.

- Without `combination_stock`, give each option its own `quantity` instead of creating combinations.
- **Start references with a letter.** One that is only digits is taken for an ID in the product's address.
- Give every product a reference of its own. A new product with one that is taken is quietly given another.
- Run it from the command line, not a web request, as 500 pictures take a while.

## Run a sale

There is no sale price, or "was" price. Either:

- create a voucher for everyone, with dates, and put its code on the site, or
- change the costs, and change them back afterwards.

```php
// Takes 20% off everything in a category. Options with a cost of their own need the same
$category->products()->each(fn($product) => $product->update(['cost' => round($product->cost * 0.8, 2)]));
```

To show what it used to cost, add a product parameter for it in `nina.json`, as for
[a weight](#charge-for-delivery-by-weight), and copy `common.embed.product.price` to print it.

## Give one customer a discount

Create a voucher at `/admin/voucher` with **Most orders that can use it** at 1, and send them the code. A voucher is for whoever has its
code. It cannot be kept to one person or product, and its limit counts everyone's orders together.

## Handle a return

1. When the goods arrive, open the order and refund what is due. The customer is emailed.
2. If they can be sold again, raise the quantity on the product, option or combination, as refunding does not.

Cancelling is for an order you have not sent, and does both for you.

## Take payment in person

An order has to be paid for through Stripe to be placed, unless there is nothing to pay. There is no form in the admin
area to enter one taken by telephone. **Mark as Paid** is for orders your own code creates:

```php
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\Order;

$order = Order::create([
    'currency_id' => Currency::main()->id,
    'name' => 'Sam Buyer',
    'email' => 'sam@example.com',
    'subtotal' => 12.50,
    'cost' => 12.50,
]);

$order->items()->create(['product_id' => $product->id, 'currency_id' => $order->currency_id, 'name' => $product->name, 'quantity' => 1, 'cost' => 12.50]);

app(Checkout::class)->charge($order);   // Paid, with the emails. It takes nothing from stock
```

## Show products on your own pages

```php
use MrJohnMain\Nina\Models\Product;

// visible() leaves out those that are inactive, not published yet or for members only
$products = Product::visible()->with('vatRate', 'options.optionType', 'options.value', 'combinations')->ordered()->paginate(12);
```

```blade
@foreach($products as $product)
    {? $groups = $product->optionGroups() ?}
    {? [$least, $most] = $product->priceRange($groups) ?}

    <a href="{{ route('product.show', $product->reference) }}">{{ $product->name }}</a>

    @if($least > 0)
        {{ $least < $most ? 'From ' : '' }}{{ Prices::display($least) }}
    @endif
@endforeach
```

Or include `nina::common.embed.product.price`, or `.buy` for the whole form.

| Method | What it gives |
| --- | --- |
| `$product->optionGroups()` | Its options, by type. Empty if it has none |
| `$product->priceRange($groups)` | The least and most it can cost, in the visitor's currency. The least is 0 if it is not for sale |
| `$product->priceFor($options)`, `stockFor($options)` | For one choice from each group. With options, leaving them out gives the product's own, which is not used |
| `$product->optionsSoldOut($groups, $combinations)` | IDs of options sold out whatever they are chosen with |
| `$product->combinationsInStock($groups)` | Lists of option IDs that can be bought together, or null if the product does not count combinations |

In a view, `Product` is the small library with `Product::featured()` and `Product::popular()`. For the model, write
`\MrJohnMain\Nina\Models\Product`.

## Use the basket from JavaScript

```js
async function basket(method, path, body = {}) {
    const response = await fetch(path, {
        method,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(body),
    });
    const answer = await response.json();

    if (!response.ok) {
        throw new Error(answer.message);
    }

    document.querySelectorAll('.basket-count').forEach((count) => count.textContent = answer.data.count);

    return answer;
}

await basket('POST', '/basket/item', { product_id: 12, options: [4, 9], quantity: 1 });
```

| Request | Sends | Does |
| --- | --- | --- |
| `POST /basket/item` | `product_id`, `quantity` and `options`, as the IDs of one option from each group | Adds to the basket |
| `PUT /basket/item/{id}` | `quantity` | Changes a line. 0 removes it |
| `DELETE /basket/item/{id}` | | Removes a line |
| `DELETE /basket` | | Empties it |
| `POST /basket/voucher` | `code` | Uses a voucher. Ten tries a minute |
| `DELETE /basket/voucher` | | Stops using it |
| `POST /currency` | `code` | Changes currency. Its answer has no `count` |

They answer 422 with a `message` to show if something cannot be done, such as being sold out, and 404 if the product,
option or line does not exist or cannot be seen. NINA's jQuery sends the token by itself.

## Add to the sales page

Name a class in `nina.json` and have it return what to show. [Charts](nina-json.html#charts) has a complete example, which
counts the orders that used each voucher.

## Put your logo in emails

Emails use Laravel's own layout, which a site can take over:

```bash
php artisan vendor:publish --tag=laravel-mail
```

Put an `<img>` with the full address of your logo in `resources/views/vendor/mail/html/header.blade.php`. Colours are in
`themes/default.css` beside it. This changes every email the site sends.

To change a subject as well, extend the notification, and name yours in `nina.commerce.notifications`:

```php
namespace App\Notifications;

class OrderConfirmation extends \MrJohnMain\Nina\Notifications\Order\Confirmation
{
    protected function subject()
    {
        return 'Thank you from ' . config('app.name') . ', order ' . $this->record->reference;
    }

    // More for the template than $order
    protected function details()
    {
        return ['telephone' => '01261 000000'];
    }
}
```

## Test your shop

A new site has no tests, so start with a `phpunit.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit bootstrap="vendor/autoload.php" colors="true">
    <testsuites>
        <testsuite name="Site">
            <directory>tests</directory>
        </testsuite>
    </testsuites>
    <php>
        <env name="APP_ENV" value="testing" force="true"/>
        <env name="DB_CONNECTION" value="sqlite" force="true"/>
        <env name="DB_DATABASE" value=":memory:" force="true"/>
        <env name="CACHE_STORE" value="array" force="true"/>
        <env name="SESSION_DRIVER" value="array" force="true"/>
        <env name="MAIL_MAILER" value="array" force="true"/>
        <env name="QUEUE_CONNECTION" value="sync" force="true"/>
    </php>
</phpunit>
```

Then something to stand in for Stripe, in `tests/FakePayments.php`, so that no test ever reaches it:

```php
namespace Tests;

use MrJohnMain\Nina\Library\StripePayments;

class FakePayments extends StripePayments
{
    public array $refunds = [];

    private string $status = 'open';

    public function available()
    {
        return true;
    }

    public function start($payment, $success_url, $cancel_url)
    {
        return (object) ['id' => 'fake-' . $payment->id, 'url' => 'https://stripe.example/pay'];
    }

    // What the customer does on Stripe's page
    public function pay()
    {
        $this->status = 'complete';
    }

    public function session($payment)
    {
        return (object) [
            'status' => $this->status,
            'payment_status' => $this->status === 'complete' ? 'paid' : 'unpaid',
            'payment_intent' => 'pi_fake',
        ];
    }

    public function stop($payment)
    {
        $this->status = $this->status === 'open' ? 'expired' : $this->status;

        return $this->session($payment);
    }

    public function refund($payment, $amount)
    {
        $this->refunds[] = $amount;
    }
}
```

And a test, in `tests/ShopTest.php`:

```php
namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Library\StripePayments;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Notifications\Order\Confirmation;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    // Sites do not have Mockery, which checking a command's output would need
    public $mockConsoleOutput = false;

    public function test_someone_can_buy_a_hat(): void
    {
        Notification::fake();
        $this->withoutVite();
        config(['nina.commerce.delivery' => []]);
        $stripe = new FakePayments();
        $this->app->instance(StripePayments::class, $stripe);
        $hat = Product::create(['name' => 'Hat', 'reference' => 'hat', 'cost' => 10, 'quantity' => 5, 'active' => true]);

        $this->post('/basket/item', ['product_id' => $hat->id, 'quantity' => 2])->assertRedirect('/basket');
        $this->post('/checkout', [
            'name' => 'Sam Buyer',
            'email' => 'sam@example.com',
            'use_address_billing' => 1,
            'line_1' => ['billing' => '1 High Street'],
            'town' => ['billing' => 'Banff'],
            'postcode' => ['billing' => 'AB45 1AA'],
            'country' => ['billing' => 'GB'],
        ])->assertRedirect('https://stripe.example/pay');

        $order = Order::first();
        $stripe->pay();
        app(Checkout::class)->sync($order);

        $this->assertSame('Paid', $order->refresh()->status);
        $this->assertSame(3, $hat->fresh()->quantity);
        Notification::assertSentTo($order, Confirmation::class);
    }
}
```

Run it with `vendor/bin/phpunit`.
