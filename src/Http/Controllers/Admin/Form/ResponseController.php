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
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request, $form_id) {

        if($form = Form::find($form_id)) {

            $field = $form->activeFields()->first();

            switch($request->blacklist) {

                case '1':
                    $responses = $form->responses()->valid();
                    break;

                case '2':
                    $responses = $form->responses()->blacklisted();
                    break;

                default:
                    $responses = $form->responses();
            }

            return datatables()->of($responses)
                            ->addColumn('first_field', function($response) use ($field) {
                                return $field ? $response->valueFor($field) : '';
                            })
                            ->toJson();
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

    /**
     * Resend the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function resend(Request $request, $form_id, $response_id)
    {
        if($form = Form::find($form_id)) {
            if($response = $form->responses()->where('form_responses.id', $response_id)->first()) {

                $response->resend();

                return $this->sendSuccess('The response has been resent');
            }

        }

        abort(404);
    }

    /**
     * Release the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function release(Request $request, $form_id, $response_id)
    {
        if($form = Form::find($form_id)) {
            if($response = $form->responses()->where('form_responses.id', $response_id)->first()) {

                $response->release();

                return $this->sendSuccess('The response has been released');
            }

        }

        abort(404);
    }
}
