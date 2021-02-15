<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Form;

use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Models\FormResponse;
use Illuminate\Http\Request;

class ResponseController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the response listing
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            return view('nina::admin.form.response.index')
                        ->with('title', 'Responses for ' . $form->name)
                        ->with('form', $form);
        }

        abort(404);
    }
    /**
     * Show the response listing
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list(Request $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            return view('nina::admin.form.response.list')
                        ->with('form', $form);
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $form_id, $response_id)
    {
        if($form = Form::find($form_id)) {
            if($response = $form->responses()->where('form_responses.id', $response_id)->first()) {

                return view('nina::admin.form.response.show')
                                ->with('title', 'Response')
                                ->with('form', $form)
                                ->with('response', $response);
            }

        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $form_id, $response_id)
    {
        if($form = Form::find($form_id)) {
            if($response = $form->responses()->where('form_responses.id', $response_id)->first()) {

                $response->delete();

                return $this->sendSuccess('The response has been deleted');
            }

        }

        abort(404);
    }
}
