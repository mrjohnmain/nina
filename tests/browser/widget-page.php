<?php

/**
 * Prints a page of NINA's browser widgets, drawn by their real views, for tests/browser/widgets.mjs.
 * It needs no site or database.
 */

use Carbon\Carbon;
use Orchestra\Testbench\Foundation\Application;

require __DIR__.'/../../vendor/autoload.php';

$app = Application::create();
$app['config']->set('nina', require __DIR__.'/../../config/nina.php');
$app['config']->set('app.timezone', 'Europe/London');
$app['config']->set('database.default', 'testing');
$app->register(\MrJohnMain\Nina\Providers\AppServiceProvider::class);
$app->register(\MrJohnMain\Nina\Providers\BladeServiceProvider::class);

// Open all day today, so the status is known whatever the time
\Illuminate\Support\Facades\Schema::create('information', function ($table) {
    $table->increments('id');
    $table->string('name');
    $table->string('reference');
    $table->text('content')->nullable();
    $table->boolean('active');
    $table->timestamps();
    $table->softDeletes();
});
\MrJohnMain\Nina\Models\Information::create(['name' => 'Hours', 'reference' => 'opening-hours', 'content' => Carbon::now('Europe/London')->format('l').': 24 hours', 'active' => true]);

$widgets = [
    'timer' => view('nina::widget.timer', ['reference' => 'test']),
    'dice' => view('nina::widget.dice', ['notation' => '2d6+1d20', 'choose' => true]),
    'checklist' => view('nina::widget.checklist', ['reference' => 'test']),
    'notes' => view('nina::widget.notes', ['reference' => 'test']),
    'countdown' => view('nina::widget.countdown', ['target' => Carbon::now()->addSeconds(3), 'label' => 'Soon', 'url' => null]),
    'countdowns' => view('nina::widget.countdowns', ['list' => 'test']),
    'fixed-dice' => view('nina::widget.dice', ['notation' => '1d6', 'choose' => false]),
];

foreach ($widgets as $name => $view) {
    echo '<section id="'.$name.'">'.$view->render().'</section>';
}

echo '<section id="hours">'.\MrJohnMain\Nina\Library\Widget::openingHours().'</section>';

// The same checklist again, which must keep in step with the first, and dice to add after the page has loaded
echo '<section id="checklist-twin">'.view('nina::widget.checklist', ['reference' => 'test'])->render().'</section>';
echo '<template id="later">'.view('nina::widget.dice', ['notation' => 'd4', 'choose' => true])->render().'</template>';
