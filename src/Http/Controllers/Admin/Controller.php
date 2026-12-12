<?php
namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class Controller extends \MrJohnMain\Nina\Http\Controllers\Controller {

    protected $title;

    protected $default_sort_column = 'name';
    protected $default_sort_direction = 'asc';

    /**
     * Show the record index.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {
        return view('nina::admin.' . $this->getRouteName() . '.index')
                        ->with('title', \Str::plural($this->getCleanName()))
                        ->with('default_sort_column', $this->default_sort_column)
                        ->with('default_sort_direction', $this->default_sort_direction);
    }

    /**
     * Show the record list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.' . $this->getRouteName() . '.list')
                        ->with('default_sort_column', $this->default_sort_column)
                        ->with('default_sort_direction', $this->default_sort_direction);
    }

    /**
     * Date for datatables
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function data(Request $request) {
        return $this->datatables()->toJson();
    }

    /**
     * Show action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id) {
        if($record = forward_static_call([$this->getClassName(), 'find'], $id)) {
            if(!view()->exists('nina::admin.' . $this->getRouteName() . '.show')) {
                return redirect()->route('admin.' . $this->getRouteName() . '.index');
            }

            return view('nina::admin.' . $this->getRouteName() . '.show')
                    ->with('record', $record)
                    ->with('title', \Str::singular($this->getCleanName()));
        }

        abort(404);
    }

    /**
     * Create action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request) {
        $class = $this->getClassName();

        $view = $request->ajax() ? 'edit' : 'full';

        // Entities edited in a modal have no full page, so go to the page that opens it
        if(!view()->exists('nina::admin.' . $this->getRouteName() . '.' . $view)) {
            return redirect()->route('admin.' . $this->getRouteName() . '.index');
        }

        return view('nina::admin.' . $this->getRouteName() . '.' . $view)
                        ->with($this->getVariableName(), with(new $class()))
                        ->with('title', 'New ' . \Str::singular($this->getCleanName()));
    }

    /**
     * Edit action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $id) {
        if($record = forward_static_call([$this->getClassName(), 'find'], $id)) {
            if(!$this->canEdit($record)) {
                abort(403);
            }

            $view = $request->ajax() ? 'edit' : 'full';

            if(!view()->exists('nina::admin.' . $this->getRouteName() . '.' . $view)) {
                return redirect()->route('admin.' . $this->getRouteName() . '.index');
            }

            return view('nina::admin.' . $this->getRouteName() . '.' . $view)
                        ->with($this->getVariableName(), $record)
                        ->with('title', 'Update ' . \Str::singular($this->getCleanName()));
        }

        abort(404);
    }

    /**
     * Full create action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function fullCreate(Request $request) {
            $class = $this->getClassName();

            return view('nina::admin.' . $this->getRouteName() . '.full')
                        ->with($this->getVariableName(), with(new $class()))
                        ->with('title', 'New ' . \Str::singular($this->getCleanName()));
    }

    /**
     * Full edit action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function fullEdit(Request $request, $id) {
        if($record = forward_static_call([$this->getClassName(), 'find'], $id)) {
            if(!$this->canEdit($record)) {
                abort(403);
            }

            return view('nina::admin.' . $this->getRouteName() . '.full')
                        ->with($this->getVariableName(), $record)
                        ->with('title', 'Update ' . \Str::singular($this->getCleanName()));
        }

        abort(404);
    }

    /**
     * Store action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(Request $request) {
        $request = resolve($this->getRequestClassName());
        $request->validated();
        $class = $this->getClassName();
        $this->validateParameters($request, new $class());

        if($record = \DB::transaction(fn() => forward_static_call([$this->getClassName(), 'create'], $request->all()))) {

            if($request->ajax()) {
                return $this->sendSuccess(\Str::singular($this->getCleanName()) . ' created');
            }

            return redirect()->route('admin.' . $this->getRouteName() . '.index')
                                        ->with('message', \Str::singular($this->getCleanName()) . ' created');
        }

        abort(403);
    }

    /**
     * Update action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(Request $request, $id) {
        $request = resolve($this->getRequestClassName());
        $request->validated();

        if($record = forward_static_call([$this->getClassName(), 'find'], $id)) {

            if(!$this->canEdit($record)) {
                abort(403);
            }

            $this->validateParameters($request, $record);

            if(\DB::transaction(fn() => $record->update($request->all()))) {

                if($request->ajax()) {
                    return $this->sendSuccess(\Str::singular($this->getCleanName()) . ' updated');
                }

                return redirect()->route('admin.' . $this->getRouteName() . '.index')
                                            ->with('message', \Str::singular($this->getCleanName()) . ' updated');
            }

            abort(403);
        }

        abort(404);
    }

    /**
     * Destroy action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $id) {
        if($record = forward_static_call([$this->getClassName(), 'find'], $id)) {

            if(!$this->canDelete($record)) {
                abort(403);
            }

            $record->delete();

            return $this->sendSuccess(\Str::singular($this->getCleanName()) . ' deleted');
        }

        abort(404);
    }

    /**
     * Check the fields that the site's nina.json adds, if the form had them
     * @param \Illuminate\Http\Request $request Request
     * @param \MrJohnMain\Nina\Models\Base $record Record
     * @return void
     */
    protected function validateParameters($request, $record) {
        if($request->has('parameters') && method_exists($record, 'parameters')) {
            [$rules, $names] = \MrJohnMain\Nina\Library\Parameter::rules($record->type, $record);

            $this->validate($request, $rules, [], $names);
        }
    }

    /**
     * Get data
     * @return \Collection
     */
    protected function getData() {
        return forward_static_call([$this->getClassName(), 'all']);
    }

    /**
     * Get query for datatables selection
     * @return \Collection
     */
    protected function query() {
        return forward_static_call([$this->getClassName(), 'query']);
    }

    /**
     * Get datatables
     * @return \Collection
     */
    protected function datatables() {

        return datatables()->of($this->query())
                    ->addColumn('can_edit', function($record) {
                        return $this->canEdit($record);
                    })
                    ->addColumn('can_delete', function($record) {
                        return $this->canDelete($record);
                    });
    }

    /**
     * Can Edit
     * @param \MrJohnMain\Nina\Models\Base $record Record
     * @return boolean
     */
    protected function canEdit(\MrJohnMain\Nina\Models\Base $record) {
        return $record->can_edit;
    }

    /**
     * Can Delete
     * @param \MrJohnMain\Nina\Models\\Base $record Record
     * @return boolean
     */
    protected function canDelete(\MrJohnMain\Nina\Models\Base $record) {
        return $record->can_delete;
    }
}