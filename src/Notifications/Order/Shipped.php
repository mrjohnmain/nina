<?php

namespace MrJohnMain\Nina\Notifications\Order;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Shipped extends Base
{
    protected $template = 'shipped';

    protected function subject()
    {
        return 'Your Order ' . $this->record->reference . ' Is on Its Way';
    }
}
