<?php

namespace MrJohnMain\Nina\Localisation;

class Currency {

    /**
     * Format cost
     * @param float $cost The cost
     */
    public static function format(Float $cost) {
        return number_format($cost, 2);
    }
}