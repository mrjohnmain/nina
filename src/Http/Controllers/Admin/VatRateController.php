<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\VatRate;
use MrJohnMain\Nina\Http\Requests\VATRate as VATRateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VatRateController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the FAQ dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.vat-rate.index')
                    ->with('title', 'VAT Rates')
                    ->with('vat_rates', VatRate::orderBy('name', 'asc')->get());
    }

    /**
     * Show the FAQ list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.vat-rate.list')
                    ->with('vat_rates', VatRate::orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.vat-rate.create')
                    ->with('title', 'Create New VAT Rate');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(VatRateRequest $request)
    {
        if($vat_rate = VatRate::create($request->all()))
            return $this->sendSuccess('The VAT Rate has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $vat_rate_id)
    {
        if($vat_rate = VatRate::find($vat_rate_id)) {
            return view('nina::admin.vat-rate.show')
                        ->with('title', 'Editing ' . $vat_rate->name)
                        ->with('vat_rate', $vat_rate);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $vat_rate_id)
    {
        if($vat_rate = VatRate::find($vat_rate_id)) {
            return view('nina::admin.vat-rate.edit')
                        ->with('title', 'Editing VAT Rate')
                        ->with('vat_rate', $vat_rate);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(VatRateRequest $request, $vat_rate_id)
    {
        if($vat_rate = VatRate::find($vat_rate_id)) {

            if($vat_rate->update($request->all()))
                return $this->sendSuccess('The VAT Rate has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $vat_rate_id)
    {
        if($vat_rate = VatRate::find($vat_rate_id)) {
            $vat_rate->delete();

            return $this->sendSuccess('The VAT Rate has been deleted');
        }

        abort(404);
    }
}
