<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Http\Requests\Currency as CurrencyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CurrencyController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the FAQ dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.currency.index')
                    ->with('title', 'Currencies')
                    ->with('currencies', Currency::orderBy('name', 'asc')->get());
    }

    /**
     * Show the FAQ list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.currency.list')
                    ->with('currencies', Currency::orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.currency.create')
                    ->with('title', 'Create New Currency');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(CurrencyRequest $request)
    {
        if($currency = Currency::create($request->all()))
            return $this->sendSuccess('The Currency has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $currency_id)
    {
        if($currency = Currency::find($currency_id)) {
            return view('nina::admin.currency.show')
                        ->with('title', 'Editing ' . $currency->name)
                        ->with('currency', $currency);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $currency_id)
    {
        if($currency = Currency::find($currency_id)) {
            return view('nina::admin.currency.edit')
                        ->with('title', 'Editing Currency')
                        ->with('currency', $currency);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(CurrencyRequest $request, $currency_id)
    {
        if($currency = Currency::find($currency_id)) {

            if($currency->update($request->all()))
                return $this->sendSuccess('The Currency has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $currency_id)
    {
        if($currency = Currency::find($currency_id)) {
            $currency->delete();

            return $this->sendSuccess('The Currency has been deleted');
        }

        abort(404);
    }
}
