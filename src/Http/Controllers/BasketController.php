<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use MrJohnMain\Nina\Http\Requests\Basket as BasketRequest;

class BasketController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::basket.index')
                    ->with('title', 'My Basket')
                    ->with('baskets', $this->active_user->basket);
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        if(!\Auth::user()->canAddBasket())
            abort(403);

        $basket = \MrJohnMain\Nina\Models\Basket::createFresh();

        return redirect()->route('basket.edit', $basket->id);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(BasketRequest $request)
    {
        if(!\Auth::user()->canAddBasket())
            abort(403);

        if($basket = \MrJohnMain\Nina\Models\Basket::create($request->all())) {
            return $this->sendResponse($basket->attributesToArray());
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $basket_id)
    {
        if($basket = \MrJohnMain\Nina\Models\Basket::find($basket_id)) {
            if(!$basket->isAuthorised())
                abort(403);

            if(\Auth::id() != $basket->user_id && !\Auth::user()->isAdmin())
                \MrJohnMain\Nina\Models\LogView::log($basket);

            return view('nina::basket.show')
                        ->with('title', $basket->name)
                        ->with('basket', $basket);
        }

        abort(404);
    }

    /**
     * Get the data
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function data(Request $request, $basket_id)
    {
        ini_set('memory_limit', '1000M');
        ini_set('max_execution_time', 600);

        if($basket = \MrJohnMain\Nina\Models\Basket::find($basket_id)) {
            if(!$basket->isAuthorised())
                abort(403);

            return response()->json($basket->flatten());

        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $basket_id)
    {
        if($basket = \MrJohnMain\Nina\Models\Basket::find($basket_id)) {
            if(!$basket->isAuthorised())
                abort(403);

            return view('nina::basket.edit')
                        ->with('title', 'Editing ' . $basket->name)
                        ->with('basket', $basket);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(BasketRequest $request, $basket_id)
    {
        if($basket = \MrJohnMain\Nina\Models\Basket::find($basket_id)) {
            if(!$basket->isAuthorised())
                abort(403);

            if($request->layers) {
                $basket->saveLayers($request->layers);
            }

            if($basket->update($request->all())) {

                return $this->sendSuccess('The basket has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $basket_id)
    {
        if($basket = \MrJohnMain\Nina\Models\Basket::find($basket_id)) {
            if(!$basket->isAuthorised())
                abort(403);

            $basket->delete();

            return $this->sendSuccess('The basket has been deleted');
        }

        abort(404);
    }
}
