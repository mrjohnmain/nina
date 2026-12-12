<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Basket;
use MrJohnMain\Nina\Models\Voucher;

class BasketController extends Controller
{
    use \MrJohnMain\Nina\Traits\Controller\Purchases;

    /**
     * Show the current visitor's basket
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $view = view()->exists('basket.index') ? view('basket.index') : view('nina::basket.index');
        $basket = Basket::current();

        return $view->with('title', 'My Basket')
                    ->with('basket', $basket)
                    ->with('totals', $basket?->totals());
    }

    /**
     * Empty the basket
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request)
    {
        Basket::current()?->items()->delete();

        return $this->basketResponse($request, 'Your basket is empty');
    }

    /**
     * Use a voucher
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function storeVoucher(Request $request)
    {
        $request->validate(['code' => 'required|string|max:255']);

        return $this->attemptPurchase($request, function() use ($request) {
            $voucher = Voucher::findByCode($request->code);

            if(!$voucher?->usable || !$basket = Basket::current()) {
                throw new \MrJohnMain\Nina\Exceptions\CheckoutException('That voucher cannot be used.');
            }

            $basket->update(['voucher_id' => $voucher->id]);

            return $this->basketResponse($request, 'Your voucher has been added');
        });
    }

    /**
     * Stop using a voucher
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function destroyVoucher(Request $request)
    {
        Basket::current()?->update(['voucher_id' => null]);

        return $this->basketResponse($request, 'Your voucher has been removed');
    }
}
