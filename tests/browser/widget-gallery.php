<?php

/**
 * Prints every widget, each in a section of its own, drawn by Widget:: from sample records in a database that is
 * thrown away, for tests/browser/widget-screenshots.mjs. It needs no site or database.
 */

use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use MrJohnMain\Nina\Library\Widget;
use MrJohnMain\Nina\Models;
use Orchestra\Testbench\Foundation\Application;

require __DIR__.'/../../vendor/autoload.php';

$app = Application::create();
$config = $app['config'];
$config->set('nina', require __DIR__.'/../../config/nina.php');
$config->set('nina.components', array_fill_keys(array_keys($config->get('nina.components')), true));
$config->set('app.timezone', 'Europe/London');
$config->set('app.url', 'http://nina.test');
$config->set('database.default', 'testing');
$config->set('auth.providers.users.model', Models\User::class);
$app['url']->forceRootUrl('http://nina.test');

foreach ([\Laravel\Ui\UiServiceProvider::class, \MrJohnMain\Nina\Providers\AppServiceProvider::class, \MrJohnMain\Nina\Providers\RouteServiceProvider::class,
    \MrJohnMain\Nina\Providers\BladeServiceProvider::class, \MrJohnMain\Html\HtmlServiceProvider::class, \Anhskohbo\NoCaptcha\NoCaptchaServiceProvider::class] as $provider) {
    $app->register($provider);
}

\Illuminate\Foundation\AliasLoader::getInstance(['Form' => \MrJohnMain\Html\FormFacade::class, 'Html' => \MrJohnMain\Html\HtmlFacade::class, 'NoCaptcha' => \Anhskohbo\NoCaptcha\Facades\NoCaptcha::class])->register();
$app['router']->getRoutes()->refreshNameLookups();
Artisan::call('migrate', ['--force' => true]);

// The same moment every time, so the pictures only change when the widgets do: a Wednesday morning
Carbon::setTestNow(Carbon::parse('2026-12-16 10:15', 'Europe/London'));

$author = Models\User::withoutEvents(fn () => Models\User::create(['name' => 'Jo Author', 'email' => 'jo@example.invalid', 'password' => '', 'active' => true, 'level' => 4]));
auth()->setUser($author);

$calendar = Models\Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);
$calendar->appointments()->create(['name' => 'Pottery workshop', 'start_at' => '2026-12-17 10:00', 'end_at' => '2026-12-17 12:30', 'active' => true, 'recur_weekly' => true, 'bookable' => true, 'capacity' => 8]);
$calendar->appointments()->create(['name' => 'Winter fair', 'start_at' => '2026-12-19 11:00', 'end_at' => '2026-12-19 16:00', 'active' => true]);
$calendar->appointments()->create(['name' => 'Book club', 'start_at' => '2026-12-14 19:00', 'end_at' => '2026-12-14 20:30', 'active' => true, 'recur_weekly' => true]);
$workshop = Models\Appointment::where('name', 'Pottery workshop')->first();
$workshop->bookings()->create(['occurs_at' => '2026-12-17 10:00', 'name' => 'Ada', 'email' => 'ada@example.invalid', 'places' => 5]);
$workshop->bookings()->create(['occurs_at' => '2026-12-24 10:00', 'name' => 'Bob', 'email' => 'bob@example.invalid', 'places' => 8]);

$poll = Models\Poll::create(['name' => 'Colour', 'reference' => 'colour', 'question' => 'Which glaze should we fire next?', 'active' => true, 'closes_at' => '2026-12-31 23:59']);
$poll->syncOptions("Celadon green\nCobalt blue\nTenmoku brown");
$results = Models\Poll::create(['name' => 'Results', 'reference' => 'results', 'question' => 'Which glaze should we fire next?', 'active' => true, 'closes_at' => '2026-12-01 00:00']);
$results->syncOptions("Celadon green\nCobalt blue\nTenmoku brown");
foreach (['Celadon green' => 9, 'Cobalt blue' => 14, 'Tenmoku brown' => 4] as $answer => $votes) {
    foreach (range(1, $votes) as $voter) {
        $results->votes()->create(['poll_option_id' => $results->options()->where('name', $answer)->value('id'), 'voter' => md5($answer.$voter)]);
    }
}

Models\Information::create(['name' => 'Opening Hours', 'reference' => 'opening-hours', 'active' => true, 'content' => "Monday: Closed\nTuesday to Friday: 9am to 5.30pm\nSaturday: 10 to 4\nSunday: 11am to 3pm\nBank holidays vary"]);

foreach ([['Kiln opening day', 'Come and see the first firing of the new kiln, and take home a seconds pot.', 2], ['New evening classes', 'Wheel-throwing for beginners, on Tuesday and Thursday evenings from January.', 9], ['Studio news', 'Glazes, guests and what the studio cat has been up to this month.', 20]] as [$name, $abstract, $days]) {
    Models\Post::withoutEvents(fn () => Models\Post::create(['user_id' => $author->id, 'name' => $name, 'reference' => \Illuminate\Support\Str::slug($name), 'abstract' => $abstract, 'content' => '<p>'.$abstract.'</p>', 'active' => true, 'registered_only' => false, 'published_at' => now()->subDays($days)]));
}

auth()->logout();

$widgets = [
    'calendar' => Widget::calendar('events'),
    'booking' => Widget::booking($workshop->id),
    'countdown' => Widget::countdown('calendar:events'),
    'countdowns' => Widget::countdown(null, ['list' => 'studio']),
    'newsletter' => Widget::newsletter(),
    'poll' => Widget::poll('colour'),
    'poll-results' => Widget::poll('results'),
    'opening-hours' => Widget::openingHours(),
    'map' => Widget::map('51.5034, -0.1276'),
    'feed' => Widget::feed('post'),
    'timer' => Widget::timer('studio'),
    'dice' => Widget::dice('2d6+1d20'),
    'checklist' => Widget::checklist('firing'),
    'notes' => Widget::notes('glazes'),
];

foreach ($widgets as $name => $html) {
    if (! $html) {
        fwrite(STDERR, "The $name widget drew nothing\n");
        exit(1);
    }

    echo '<section class="gallery-item" id="'.$name.'">'.$html.'</section>';
}

// What the calendar's script asks for, as the page is not served by NINA
echo '<script type="application/json" id="calendar-events">'.json_encode($calendar->eventsBetween(Carbon::parse('2026-12-13'), Carbon::parse('2027-01-24'))).'</script>';
