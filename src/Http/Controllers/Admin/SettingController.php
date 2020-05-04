<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Setting;
use MrJohnMain\Nina\Http\Requests\Setting as SettingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the Setting dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.setting.index')
                    ->with('title', 'Settings')
                    ->with('settings', Setting::all());
    }

    /**
     * Show the Setting list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.setting.list')
                    ->with('settings', Setting::all());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.setting.create')
                    ->with('title', 'Create New Setting');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(SettingRequest $request)
    {
        if($setting = Setting::create($request->all()))
            return $this->sendSuccess('The Setting has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $setting_id)
    {
        if($setting = Setting::find($setting_id)) {
            return view('nina::admin.setting.show')
                        ->with('title', 'Setting')
                        ->with('setting', $setting);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $setting_id)
    {
        if($setting = Setting::find($setting_id)) {
            return view('nina::admin.setting.edit')
                        ->with('title', 'Editing Setting')
                        ->with('setting', $setting);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(Request $request, $setting_id)
    {
        if($setting = Setting::find($setting_id)) {

            if($setting->update($request->all()))
                return $this->sendSuccess('The Setting has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $setting_id)
    {
        if($setting = Setting::find($setting_id)) {
            $setting->delete();

            return $this->sendSuccess('The settomg has been deleted');
        }

        abort(404);
    }
}
