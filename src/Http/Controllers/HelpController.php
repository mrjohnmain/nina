<?php

namespace MrJohnMain\Nina\Http\Controllers;

use MrJohnMain\Nina\Models\Help;
use MrJohnMain\Nina\Http\Requests\Help as HelpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HelpController extends Controller
{
    protected $route_prefix = '';

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $view = view()->exists($this->route_prefix . 'help.index') ? view($this->route_prefix . 'help.index') : view('nina::' . $this->route_prefix . 'help.index');

        return view($view)
                    ->with('title', 'My Help Tickets')
                    ->with('help_open', $this->active_user->helpOpen)
                    ->with('help_closed', $this->active_user->helpClosed);
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        $view = view()->exists($this->route_prefix . 'help.create') ? view($this->route_prefix . 'help.create') : view('nina::' . $this->route_prefix . 'help.create');

        return view($view)
                    ->with('title', 'Create New Ticket');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(HelpRequest $request)
    {
        $input = [
            'name' => $request->name,
            'content' => $request->content,
        ];

        if($help = Help::create($input)) {
            if($request->hasFile('file')) {
                $help->saveFile($request->file('file'));
            }

            return redirect()->route($this->route_prefix . 'help.index')->with('message', 'Ticket created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $help_id)
    {
        if($help = Help::find($help_id)) {
            if(!$help->isAuthorised())
                abort(403);

            $view = view()->exists($this->route_prefix . 'help.show') ? view($this->route_prefix . 'help.show') : view('nina::' . $this->route_prefix . 'help.show');

            return view($view)
                        ->with('title', 'Ticket ' . $help->id . ': ' . $help->name)
                        ->with('help', $help);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $help_id)
    {
        return redirect()->route($this->route_prefix . 'help.edit', $help_id);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(HelpRequest $request, $help_id)
    {
        if($help = Help::find($help_id)) {
            if(!$help->isAuthorised())
                abort(403);

            if($help->update($request->all()))
                return redirect()->route($this->route_prefix . 'help.show', $help->id)->with('message', 'Ticket updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $help_id)
    {
        if($help = Help::find($help_id)) {
            if(!$help->isAuthorised())
                abort(403);

            $help->delete();

            return $this->sendSuccess('The help ticket has been deleted');
        }

        abort(404);
    }

    /**
     * Download associated file
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function download(Request $request, $help_id)
    {
        if($help = Help::find($help_id)) {
            if(!$help->isAuthorised())
                abort(403);

            if(!$help->hasFile())
                abort(404);

            return response()->download($help->path, $help->clean_filename);
        }

        abort(404);
    }

    /**
     * Close ticket
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function close(Request $request, $help_id)
    {
        if($help = Help::find($help_id)) {
            if(!$help->isAuthorised())
                abort(403);

            $help->close();

            return redirect()->route($this->route_prefix . 'help.index')->with('message', 'The help ticket has been closed');
        }

        abort(404);
    }

    /**
     * Reopen ticket
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function reopen(Request $request, $help_id)
    {
        if($help = Help::find($help_id)) {
            if(!$help->isAuthorised())
                abort(403);

            $help->reopen();

            return redirect()->route($this->route_prefix . 'help.show', $help->id)->with('message', 'The help ticket has been reopened');
        }

        abort(404);
    }
}
