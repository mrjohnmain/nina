<?php

namespace MrJohnMain\Nina\Traits\Controller;

use MrJohnMain\Nina\Exceptions\CheckoutException;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait ChangesOrders {

    /**
     * Do something to an order or payment, saying why if it cannot be done
     * @param callable $action What to do
     * @param string $message Message for when it has been done
     * @return \Illuminate\Http\JsonResponse
     */
    protected function attemptChange(callable $action, $message) {
        try {
            $action();
        }
        catch(CheckoutException $exception) {
            return $this->sendFailure($exception->getMessage(), 422);
        }

        return $this->sendSuccess($message);
    }
}
