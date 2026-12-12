<?php

namespace MrJohnMain\Nina\Notifications\Order;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Cancelled extends Base
{
    protected $template = 'cancelled';

    protected function subject()
    {
        return 'Your Order ' . $this->record->reference . ' Has Been Cancelled';
    }
}
