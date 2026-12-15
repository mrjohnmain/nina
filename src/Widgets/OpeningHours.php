<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Information;
use MrJohnMain\Nina\Library\OpeningHours as Hours;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;

/**
 * The opening hours from the admin area's information, with whether it is open now:
 * Widget::openingHours(), or Widget::openingHours('summer-hours') for another information record
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class OpeningHours implements Widget {

    protected $reference = 'opening-hours';

    public function __construct(?Base $model = null) {
    }

    /**
     * Nothing is sent to the server
     * @return false
     */
    public function process(Request $request) {
        return false;
    }

    public function render() {
        $week = Hours::week(Information::get($this->reference, ''));

        // Hours it cannot read still show as a table, without saying whether it is open
        return $week ? view('nina::widget.opening-hours')
                            ->with('week', $week)
                            ->with('reference', $this->reference)
                            ->render()
                     : view('nina::common.embed.opening-hours')
                            ->with('reference', $this->reference)
                            ->render();
    }

    /**
     * @param string [$reference=null] Information reference
     * @return Widget|false
     */
    public static function load($reference = null) {
        $hours = new self();
        $hours->reference = $reference ?: $hours->reference;

        return Information::get($hours->reference, '') === '' ? false : $hours;
    }
}
