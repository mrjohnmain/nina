<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Faq;
use MrJohnMain\Nina\Http\Requests\Faq as FaqRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FaqController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the FAQ dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.faq.index')
                    ->with('title', 'Frequently Asked Questions')
                    ->with('faqs', Faq::orderBy('sequence', 'asc')->get());
    }

    /**
     * Show the FAQ list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.faq.list')
                    ->with('faqs', Faq::orderBy('sequence', 'asc')->get());
    }

    public function doSort(Request $request) {
        if($request->faq_id && is_array($request->faq_id)) {
            foreach($request->faq_id as $index => $faq_id) {
                Faq::where('id', $faq_id)->update(['sequence' => $index + 1]);
            }

            return $this->sendSuccess();
        }

        abort(403);
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.faq.create')
                    ->with('title', 'Create New FAQ');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(FaqRequest $request)
    {
        if($faq = Faq::create($request->all()))
            return $this->sendSuccess('The FAQ has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $faq_id)
    {
        if($faq = Faq::find($faq_id)) {
            return view('nina::admin.faq.show')
                        ->with('title', 'Editing ' . $faq->name)
                        ->with('faq', $faq);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $faq_id)
    {
        if($faq = Faq::find($faq_id)) {
            return view('nina::admin.faq.edit')
                        ->with('title', 'Editing ' . $faq->name)
                        ->with('faq', $faq);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(FaqRequest $request, $faq_id)
    {
        if($faq = Faq::find($faq_id)) {

            if($faq->update($request->all()))
                return $this->sendSuccess('The FAQ has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $faq_id)
    {
        if($faq = Faq::find($faq_id)) {
            $faq->delete();

            return $this->sendSuccess('The FAQ has been deleted');
        }

        abort(404);
    }
}
