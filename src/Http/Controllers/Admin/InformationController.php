<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Information;
use MrJohnMain\Nina\Http\Requests\Information as InformationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InformationController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the Information dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.information.index')
                    ->with('title', 'Site Information')
                    ->with('information', Information::get());
    }

    /**
     * Show the Information list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.information.list')
                    ->with('information', Information::get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.information.create')
                    ->with('title', 'Create New Site Information');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(InformationRequest $request)
    {
        if($information = Information::create($request->all()))
            return $this->sendSuccess('The Site Information has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $information_id)
    {
        if($information = Information::find($information_id)) {
            return view('nina::admin.information.show')
                        ->with('title', 'Site Information for ' . $information->name)
                        ->with('information', $information);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $information_id)
    {
        if($information = Information::find($information_id)) {
            return view('nina::admin.information.edit')
                        ->with('title', 'Editing Site Information for ' . $information->name)
                        ->with('information', $information);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(InformationRequest $request, $information_id)
    {
        if($information = Information::find($information_id)) {

            if($information->update($request->all()))
                return $this->sendSuccess('The Site Information has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $information_id)
    {
        if($information = Information::find($information_id)) {
            $information->delete();

            return $this->sendSuccess('The site information has been deleted');
        }

        abort(404);
    }
}
