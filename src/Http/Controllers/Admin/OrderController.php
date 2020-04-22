<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Http\Requests\Order as OrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the FAQ dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.order.index')
                    ->with('title', 'Orders')
                    ->with('categories', Order::active()->orderBy('sequence', 'asc')->get());
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            return view('nina::admin.order.show')
                        ->with('title', 'Editing ' . $order->name)
                        ->with('order', $order);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            return view('nina::admin.order.edit')
                        ->with('title', 'Editing ' . $order->name)
                        ->with('order', $order);
        }

        abort(404);
    }

    /**
     * Ship the order
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function ship(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            if($order->ship())
                return $this->sendSuccess('The Order has been shipped');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Charge the order
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function charge(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            if($order->charge())
                return $this->sendSuccess('Payment has been taken');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Cancel the order
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function cancel(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            if($order->cancel())
                return $this->sendSuccess('Payment has been cancelled');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(OrderRequest $request, $order_id)
    {
        if($order = Order::find($order_id)) {

            if($order->update($request->all()))
                return $this->sendSuccess('The Order has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            $order->delete();

            return $this->sendSuccess('The Order has been deleted');
        }

        abort(404);
    }
}
