<?php

namespace MrJohnMain\Nina\Traits\Controller;

use MrJohnMain\Nina\Exceptions\CheckoutException;
use MrJohnMain\Nina\Library\Basket;

/**
 * Answers for pages that work without JavaScript, and for a site's own scripts.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Purchases {

    /**
     * Do something, telling the visitor if it cannot be done
     * @param \Illuminate\Http\Request $request Request
     * @param callable $action What to do, returning the response
     * @param string [$route=basket.index] Where to go if it cannot be done
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function attemptPurchase($request, callable $action, $route = 'basket.index') {
        try {
            return $action();
        }
        catch(CheckoutException $exception) {
            if($request->expectsJson()) {
                return $this->sendFailure($exception->getMessage(), 422);
            }

            return redirect()->route($route)->withInput()->with('error', $exception->getMessage());
        }
    }

    /**
     * Back to the basket, or how many things are in it for a script
     * @param \Illuminate\Http\Request $request Request
     * @param string $message Message
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function basketResponse($request, $message) {
        if($request->expectsJson()) {
            return $this->sendResponse(['count' => Basket::count()], $message);
        }

        return redirect()->route('basket.index')->with('message', $message);
    }
}
