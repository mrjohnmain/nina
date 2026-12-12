<?php

namespace MrJohnMain\Nina\Http\Controllers\Basket;

use MrJohnMain\Nina\Http\Requests\BasketItem as BasketItemRequest;
use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Basket;
use MrJohnMain\Nina\Models\Product;

class ItemController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    use \MrJohnMain\Nina\Traits\Controller\Purchases;

    /**
     * Add a product to the basket
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function store(BasketItemRequest $request)
    {
        $product = Product::visible()->findOrFail($request->product_id);
        $options = $product->activeOptions()->with('optionType', 'value')->findOrFail(array_values(array_unique($request->input('options', []))));

        return $this->attemptPurchase($request, function() use ($request, $product, $options) {
            Basket::add($product, $options, (int) $request->input('quantity', 1));

            return $this->basketResponse($request, $product->name . ' has been added to your basket');
        });
    }

    /**
     * Change how many there are, where none removes it
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:0']);
        $item = $this->item($id);

        return $this->attemptPurchase($request, function() use ($request, $item) {
            $request->quantity > 0 ? Basket::setQuantity($item, (int) $request->quantity) : $item->delete();

            return $this->basketResponse($request, 'Your basket has been updated');
        });
    }

    /**
     * Remove something from the basket
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        $this->item($id)->delete();

        return $this->basketResponse($request, 'Your basket has been updated');
    }

    /** Only ever from the visitor's own basket */
    private function item($id)
    {
        return Basket::current()?->items()->find($id) ?? abort(404);
    }
}
