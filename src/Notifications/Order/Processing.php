<?php

namespace MrJohnMain\Nina\Notifications\Order;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Processing extends Base
{
    protected $template = 'processing';

    protected function subject()
    {
        return 'We Have Your Order ' . $this->record->reference;
    }
}
