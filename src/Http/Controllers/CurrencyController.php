<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Prices;

class CurrencyController extends Controller
{
    /**
     * Show prices in another currency, and go back to the same page
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate(['code' => 'required|string|size:3']);

        if(!Prices::choose($request->code)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['code' => 'We do not sell in that currency.']);
        }

        return $request->expectsJson() ? $this->sendSuccess() : redirect()->back(fallback: route('basket.index'));
    }
}
