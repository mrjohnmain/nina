<?php

namespace MrJohnMain\Nina\Notifications\Order;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Confirmation extends Base
{
    protected $template = 'confirmation';

    protected function subject()
    {
        return 'Your Order ' . $this->record->reference;
    }
}
