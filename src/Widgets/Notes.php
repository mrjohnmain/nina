<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;

/**
 * A notepad kept in the visitor's browser as they type.
 * Its reference keeps separate notepads apart: Widget::notes('ideas')
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Notes implements Widget {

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
        return view('nina::widget.notes')
                    ->with('reference', $this->reference)
                    ->render();
    }

    /**
     * @param string [$reference=null] Which notepad
     * @return Widget
     */
    public static function load($reference = null) {
        $widget = new self();
        $widget->reference = Str::slug((string) $reference) ?: 'default';

        return $widget;
    }
}
