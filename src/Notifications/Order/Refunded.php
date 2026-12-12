<?php

namespace MrJohnMain\Nina\Notifications\Order;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Refunded extends Base
{
    protected $template = 'refunded';

    protected $amount;

    /**
     * @param \MrJohnMain\Nina\Models\Order $record Order
     * @param float $amount How much, in the order's currency
     */
    public function __construct($record, $amount)
    {
        parent::__construct($record);

        $this->amount = $amount;
    }

    protected function subject()
    {
        return 'A Refund for Your Order ' . $this->record->reference;
    }

    protected function details()
    {
        return ['amount' => $this->amount];
    }
}
