<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Text;
use MrJohnMain\Nina\Http\Requests\Text as TextRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TextController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the Text dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.text.index')
                    ->with('title', 'Site Text')
                    ->with('text', Text::get());
    }

    /**
     * Show the Text list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.text.list')
                    ->with('text', Text::get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.text.create')
                    ->with('title', 'Create New Site Text');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(TextRequest $request)
    {
        if($text = Text::create($request->all()))
            return $this->sendSuccess('The Site Text has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $text_id)
    {
        if($text = Text::find($text_id)) {
            return view('nina::admin.text.show')
                        ->with('title', 'Site Text for ' . $text->name)
                        ->with('text', $text);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $text_id)
    {
        if($text = Text::find($text_id)) {
            return view('nina::admin.text.edit')
                        ->with('title', 'Editing Site Text for ' . $text->name)
                        ->with('text', $text);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(TextRequest $request, $text_id)
    {
        if($text = Text::find($text_id)) {

            if($text->update($request->all()))
                return $this->sendSuccess('The Site Text has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $text_id)
    {
        if($text = Text::find($text_id)) {
            $text->delete();

            return $this->sendSuccess('The site text has been deleted');
        }

        abort(404);
    }
}
