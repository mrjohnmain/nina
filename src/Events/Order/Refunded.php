<?php

namespace MrJohnMain\Nina\Events\Order;

/**
 * Some or all of an order's money has been returned. Cancelling a paid order is only announced as that.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Refunded extends Event
{
    /**
     * @param \MrJohnMain\Nina\Models\Order $order Order
     * @param float $amount How much, in the order's currency
     */
    public function __construct($order, public $amount)
    {
        parent::__construct($order);
    }
}
