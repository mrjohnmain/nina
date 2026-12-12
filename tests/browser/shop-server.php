<?php

/**
 * A pretend shop to click through, with a page in place of Stripe's and a mailbox at /pretend/mail.
 * It needs no database, keys or site, apart from the assets of one that has been built:
 *
 *   php tests/browser/shop-server.php ../mysite/public/build [port]
 *
 * Log in as admin@example.invalid or customer@example.invalid, with the password correct-password.
 * Everything is forgotten when it starts again. tests/browser/shop.mjs drives it in a real browser.
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductCombination;
use MrJohnMain\Nina\Tests\CommerceTestCase;
use MrJohnMain\Nina\Tests\Support\FakeStripe;
use Stripe\ApiRequestor;

require __DIR__.'/../../vendor/autoload.php';

const DEFAULT_PORT = 8123;

if (PHP_SAPI === 'cli') {
    $build = realpath($argv[1] ?? '');
    $port = (int) ($argv[2] ?? DEFAULT_PORT);

    if (! $build || ! is_file($build.'/manifest.json')) {
        exit("Give the public/build directory of a site that has been built.\n");
    }

    $home = sys_get_temp_dir().'/nina-shop-'.$port;
    exec('rm -rf '.escapeshellarg($home));

    foreach (['public', 'mail', 'storage/framework/views', 'storage/framework/sessions', 'storage/framework/cache', 'storage/logs'] as $directory) {
        mkdir($home.'/'.$directory, 0777, true);
    }

    symlink($build, $home.'/public/build');
    touch($home.'/shop.sqlite');
    echo "http://127.0.0.1:$port/product\n";
    passthru('NINA_SHOP='.escapeshellarg($home).' '.escapeshellarg(PHP_BINARY)." -S 127.0.0.1:$port ".escapeshellarg(__FILE__));
    exit;
}

$home = getenv('NINA_SHOP');
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$asset = realpath($home.'/public'.$path);

if (str_starts_with($path, '/build/') && $asset && str_starts_with($asset, realpath($home.'/public/build').'/')) {
    header('Content-Type: '.(['js' => 'text/javascript', 'css' => 'text/css', 'woff2' => 'font/woff2'][pathinfo($asset, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($asset);

    return;
}

$shop = new class('shop') extends CommerceTestCase
{
    protected function getEnvironmentSetUp($app): void
    {
        $home = getenv('NINA_SHOP');
        parent::getEnvironmentSetUp($app);
        $app->useStoragePath($home.'/storage');
        $app->usePublicPath($home.'/public');
        $app['config']->set([
            'app.debug' => true,
            'app.env' => 'local',
            'app.name' => 'Pretend Shop',
            'app.url' => 'http://'.$_SERVER['HTTP_HOST'],
            'cashier.secret' => 'sk_pretend',
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $home.'/shop.sqlite',
            'session.driver' => 'file',
            'session.files' => $home.'/storage/framework/sessions',
            'view.compiled' => $home.'/storage/framework/views',
            'logging.default' => 'single',
            'logging.channels.single.path' => $home.'/storage/logs/shop.log',
            'cache.default' => 'file',
            'cache.stores.file.path' => $home.'/storage/framework/cache',
            'cookie-consent.enabled' => false,
            'nina.commerce.countries' => ['GB' => 'United Kingdom', 'IE' => 'Ireland'],
            'nina.commerce.delivery' => ['post' => ['name' => 'Post', 'cost' => 3.95, 'free-from' => 100, 'countries' => ['GB']], 'courier' => ['name' => 'Courier', 'cost' => 9, 'countries' => ['GB']], 'air' => ['name' => 'Airmail', 'cost' => 12, 'countries' => ['IE']]],
            'nina.commerce.delivery-vat' => 20,
        ]);
    }

    /** A year of orders, the same each time, so that the sales page has something to show */
    private function pretendThatItHasBeenBusy(): void
    {
        mt_srand(1);
        $products = Product::all();
        $main = Currency::main();

        foreach (range(2, 360) as $days) {
            foreach (range(1, mt_rand(0, $days < 120 ? 3 : 2) ?: 1) as $turn) {
                $product = $products[min(mt_rand(0, 4), mt_rand(0, 3))];
                $when = now()->subDays($days)->setTime(mt_rand(8, 20), 0);
                $product->logs()->create(['ip' => '127.0.0.1'])->forceFill(['created_at' => $when])->saveQuietly();

                if (mt_rand(1, 3) === 1) {
                    continue;
                }

                $quantity = mt_rand(1, 3);
                $order = Order::create(['currency_id' => $main->id, 'name' => 'Past Customer', 'email' => 'past@example.invalid', 'cost' => $product->cost * $quantity, 'created_at' => $when, 'ordered_at' => $when, 'charged_at' => $when, 'shipped_at' => $when]);
                $order->items()->create(['product_id' => $product->id, 'currency_id' => $main->id, 'name' => $product->name, 'quantity' => $quantity, 'cost' => $product->cost]);
            }
        }
    }

    public function fill(): void
    {
        $rate = $this->vatRate(20);
        $this->currency();
        $this->currency(['name' => 'Yen', 'symbol' => '¥', 'code' => 'JPY', 'exchange_rate' => 190]);
        $this->voucher();
        $this->user(['name' => 'Ada Admin', 'email' => 'admin@example.invalid', 'level' => 4]);
        $this->user(['name' => 'Cam Customer', 'email' => 'customer@example.invalid']);
        $this->product(['name' => 'Scarf', 'reference' => 'scarf', 'vat_rate_id' => $rate->id]);
        $hat = $this->product(['name' => 'Hat', 'reference' => 'hat', 'cost' => 10, 'vat_rate_id' => $rate->id]);
        $this->option($hat, ['cost' => 12]);
        $this->option($hat, [], 'Small');
        $this->option($hat, ['cost' => 11.5], 'Red', 'Colour');
        $this->option($hat, ['quantity' => 0], 'Blue', 'Colour');
        $jumper = $this->product(['name' => 'Jumper', 'reference' => 'jumper', 'cost' => 30, 'combination_stock' => true]);
        [$large, $small] = [$this->option($jumper), $this->option($jumper, [], 'Small')];
        [$green, $grey] = [$this->option($jumper, [], 'Green', 'Colour'), $this->option($jumper, [], 'Grey', 'Colour')];
        $jumper->combinations()->create(['options' => ProductCombination::key([$large, $green]), 'quantity' => 2]);
        $jumper->combinations()->create(['options' => ProductCombination::key([$small, $grey]), 'quantity' => 3]);
        $this->product(['name' => 'Gloves', 'reference' => 'gloves', 'quantity' => 0]);
        $this->pretendThatItHasBeenBusy();
    }
};

$app = $shop->createApplication();

// Stripe's side of things, which has to be remembered between requests
$stripe = new FakeStripe();
$sessions = $home.'/stripe.json';
$stripe->sessions = is_file($sessions) ? json_decode(file_get_contents($sessions), true) : [];
ApiRequestor::setHttpClient($stripe);

$kernel = $app->make(Kernel::class);

if (! is_file($home.'/ready')) {
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->call('migrate', ['--force' => true]);
    $shop->fill();
    touch($home.'/ready');
}

Event::listen(MessageSent::class, function (MessageSent $event) use ($home) {
    $email = $event->message;
    file_put_contents(sprintf('%s/mail/%03d.html', $home, count(glob($home.'/mail/*')) + 1), '<p><b>To:</b> '.e($email->getTo()[0]->getAddress()).' <b>Subject:</b> <span class="subject">'.e($email->getSubject()).'</span></p>'.$email->getHtmlBody());
});

Route::get('pretend/mail', fn () => implode('<hr>', array_map('file_get_contents', glob($home.'/mail/*.html'))) ?: 'Nothing yet');

Route::get('pretend/stripe/{id}', function ($id) use ($stripe) {
    $params = $stripe->sessions[$id]['params'];
    $lines = collect($params['line_items'])->map(fn ($line) => '<li>'.e($line['quantity'].' x '.$line['price_data']['product_data']['name'].', '.$line['price_data']['unit_amount'].' '.$line['price_data']['currency']).'</li>')->implode('');

    return '<h1>Pretend Stripe</h1><ul>'.$lines.'</ul><p><a id="pay" href="/pretend/stripe/'.e($id).'/pay">Pay</a> <a id="slow" href="/pretend/stripe/'.e($id).'/slow">Pay by bank debit</a> <a id="cancel" href="'.e($params['cancel_url']).'">Give up</a></p>';
});

Route::get('pretend/stripe/{id}/{how}', function ($id, $how) use ($stripe) {
    $how === 'pay' ? $stripe->pay($id) : $stripe->payLater($id);

    return redirect()->away($stripe->sessions[$id]['params']['success_url']);
});

$request = Request::capture();
$response = $kernel->handle($request);

// The page to pay on is this server's, rather than Stripe's
foreach ($stripe->sent('checkout/sessions') as $sent) {
    $id = array_key_last($stripe->sessions);
    $stripe->sessions[$id]['params'] = $sent['params'];
    $response->headers->set('Location', '/pretend/stripe/'.$id);
}

file_put_contents($sessions, json_encode($stripe->sessions));
$response->send();
$kernel->terminate($request, $response);
