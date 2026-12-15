<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;

/**
 * A checklist to tick off, kept in the visitor's browser.
 * Its reference keeps separate lists apart: Widget::checklist('packing')
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Checklist implements Widget {

    protected $reference = 'default';

    public function __construct(?Base $model = null) {
    }

    /**
     * Nothing is sent to the server, as it lives in the browser
     * @return false
     */
    public function process(Request $request) {
        return false;
    }

    public function render() {
        return view('nina::widget.checklist')
                    ->with('reference', $this->reference)
                    ->render();
    }

    /**
     * @param string [$reference=null] Which list
     * @return Widget
     */
    public static function load($reference = null) {
        $widget = new self();
        $widget->reference = Str::slug((string) $reference) ?: 'default';

        return $widget;
    }
}
