<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;

/**
 * Any mix of D4, D6, D8, D10, D12, D20 and D100, rolled in the browser with a tumble.
 * Its reference is the dice to start with, in dice notation: Widget::dice('2d6+1d20'). With ['choose' => false]
 * visitors only roll those, as for a game's own dice: Widget::dice('2d6', ['choose' => false])
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Dice implements Widget {

    protected $notation = '';

    /** Whether visitors choose the dice, or only roll those given */
    protected $choose = true;

    public function __construct(?Base $model = null) {
    }

    /**
     * Nothing is sent to the server, as the dice are rolled in the browser
     * @return false
     */
    public function process(Request $request) {
        return false;
    }

    public function render() {
        return view('nina::widget.dice')
                    ->with('notation', $this->notation)
                    ->with('choose', $this->choose)
                    ->render();
    }

    /**
     * @param string [$reference=null] Dice to start with, such as 2d6+1d20
     * @param array [$options=[]] choose: false to only roll the dice given, without choosing
     * @return Widget|false
     */
    public static function load($reference = null, array $options = []) {
        $dice = new self();
        $dice->notation = preg_replace('/[^0-9d+ ]/', '', strtolower((string) $reference));
        $dice->choose = (bool) ($options['choose'] ?? true);

        // Without choosing, there must be dice to roll
        if(!$dice->choose && $dice->notation === '') {
            return false;
        }

        return $dice;
    }
}
