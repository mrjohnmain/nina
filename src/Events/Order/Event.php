<?php

namespace MrJohnMain\Nina\Events\Order;

/**
 * Something that has happened to an order, for a site to listen for. It has been saved by then.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
abstract class Event
{
    /**
     * @param \MrJohnMain\Nina\Models\Order $order Order
     */
    public function __construct(public $order)
    {
    }
}
