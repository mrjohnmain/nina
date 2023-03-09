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
        return view('nina::admin..' . $this->getRouteName() . '.index')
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
        return view('nina::admin.' . $this->getRouteName() . '.edit')
                        ->with($this->getVariableName(), with(new $class()))
                        ->with('title', 'New ' . $this->getCleanName());
    }

    /**
     * Edit action
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $id) {
        if($record = forward_static_call([$this->getClassName(), 'find'], $id)) {
            if(!$this->canEdit($record))
                abort(403);

            return view('nina::admin.' . $this->getRouteName() . '.edit')
                        ->with($this->getVariableName(), $record)
                        ->with('title', 'Update ' . $this->getCleanName());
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

        if($record = forward_static_call([$this->getClassName(), 'create'], $request->all())) {
            return $this->sendSuccess(\Str::singular($this->getCleanName()) . ' created');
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
            if(!$this->canEdit($record))
                abort(403);

            if($record->update($request->all())) {
                return $this->sendSuccess(\Str::singular($this->getCleanName()) . ' updated');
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

            if(!$this->canDelete($record))
                abort(403);

            $record->delete();

            return $this->sendSuccess(\Str::singular($this->getCleanName()) . ' deleted');
        }

        abort(404);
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
        return true;
    }

    /**
     * Can Delete
     * @param \MrJohnMain\Nina\Models\\Base $record Record
     * @return boolean
     */
    protected function canDelete(\MrJohnMain\Nina\Models\Base $record) {
        return true;
    }

    /**
     * Get base name
     * @return string
     */
    protected function getBaseName() {
        return str_replace('Controller', '', class_basename(get_called_class()));
    }

    /**
     * Generate model class name
     * @return string
     */
    protected function getClassName() {
        return '\MrJohnMain\Nina\Models\\' . $this->getBaseName();
    }

    /**
     * Generate request class name
     * @return string
     */
    protected function getRequestClassName() {
        return '\MrJohnMain\Nina\Http\Requests\\' . $this->getBaseName();
    }

    /**
     * Get clean name
     * @return string
     */
    protected function getCleanName() {

        if($this->title) {
            return $this->title;
        }

        $identifier = \Str::kebab($this->getBaseName());

        return config('nina.sections.' . $identifier, ucwords(\Str::snake($this->getBaseName(), ' ')));
    }

    /**
     * Generate route name
     * @return string
     */
    protected function getRouteName() {
        return \Str::kebab($this->getBaseName());
    }

    /**
     * Generate variable name
     * @return string
     */
    protected function getVariableName() {
        return \Str::snake($this->getBaseName());
    }

    /**
     * Generate table name
     * @return string
     */
    protected function getTableName() {
        return \Str::snake(\Str::plural($this->getBaseName()));
    }

    /**
     * Generate foreign key name
     * @return string
     */
    protected function getForeignKeyName() {
        return \Str::snake($this->getBaseName()) . '_id';
    }
}