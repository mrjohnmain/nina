<?php

namespace MrJohnMain\Nina\Http\Controllers\Basket;

use Illuminate\Http\Request;

class ItemController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $basket_id)
    {
        if($basket = \MrJohnMain\Nina\Models\Basket::find($basket_id)) {

            if(!$basket->isAuthorised())
                abort(403);

            return view('nina::basket.basket-item.index')
                            ->with('title', 'Baket Items')
                            ->with('basket', $basket)
                            ->with('basket_items', $basket->items);
        }

        abort(404);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(Request $request, $basket_id)
    {
        if($basket = \MrJohnMain\Nina\Models\Basket::find($basket_id)) {

            if(!$basket->isAuthorised())
                abort(403);

            $input = [
                'content' => $request->content,
            ];

            if($basket_item = $basket->items()->create($input)) {
                return redirect()->route('basket.show', $basket->id)->with('message', 'Ticket basket_item created');
            }
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $basket_id, $basket_item_id)
    {
        if($basket = \MrJohnMain\Nina\Models\Basket::find($basket_id)) {

            if($item = $basket->items->where('id', $basket_item_id)->first()) {

                if(!$basket_item->isAuthorised())
                    abort(403);

                $basket_item->delete();

                return $this->sendSuccess('The basket_item has been deleted');
            }

        }

        abort(404);
    }
}
