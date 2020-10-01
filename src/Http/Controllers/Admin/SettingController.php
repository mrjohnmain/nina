<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Setting;

class SettingController extends Controller
{
    protected $default_sort_column = 'key';

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(Request $request, $id)
    {
        if($setting = Setting::find($id)) {

            if($setting->update(['value' => $request->value]))
                return $this->sendSuccess('The Setting has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }
}
