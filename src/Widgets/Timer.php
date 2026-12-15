<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;

/**
 * Named timers that can be started and stopped, kept in the visitor's browser.
 * Its reference keeps separate sets of timers apart: Widget::timer('project-a')
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Timer implements Widget {

    protected $reference = 'default';

    public function __construct(?Base $model = null) {
    }

    /**
     * Nothing is sent to the server, as the timers live in the browser
     * @param Request $request Request
     * @return false
     */
    public function process(Request $request) {
        return false;
    }

    /**
     * @return string
     */
    public function render() {
        return view('nina::widget.timer')
                    ->with('reference', $this->reference)
                    ->render();
    }

    /**
     * @param string [$reference=null] Which set of timers
     * @return Widget
     */
    public static function load($reference = null) {
        $timer = new self();
        $timer->reference = Str::slug((string) $reference) ?: 'default';

        return $timer;
    }
}
