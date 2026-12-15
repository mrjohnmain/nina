<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Inertia\Inertia;
use MrJohnMain\Nina\Interfaces\VuePage;
use MrJohnMain\Nina\Library\AdminSearch;

/**
 * A kind of record in the admin area. A subclass describes its table and form, and
 * resources/assets/js/panel/pages draws them, so that every kind works in the same way.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
abstract class ResourceController extends \MrJohnMain\Nina\Http\Controllers\Controller implements VuePage
{
    use \MrJohnMain\Nina\Traits\Controller\DescribesFields;

    protected const PER_PAGE = 20;

    /** Columns that searching the table looks in, or none if it cannot be searched */
    protected const SEARCHED = ['name', 'reference'];

    /** What records are called, if it is not the name of the class */
    protected $title;

    /** What one is called, for those whose plural cannot be worked back from */
    protected $singular;

    protected $default_sort_column = 'name';
    protected $default_sort_direction = 'asc';

    /** What the records belong to, for a NestedResourceController */
    protected $parent;

    /**
     * The table's columns
     * @return array Each with a key and label, a type of text, number, date, datetime, short, badge, boolean, link or image, whether it
     * can be sorted by, a value if that is not the attribute called key, and an order if that is not a column of its table
     */
    abstract protected function columns();

    /**
     * The form for a record
     * @param \MrJohnMain\Nina\Models\Base $record Record
     * @return array Sections, each with a title, its fields and whether it goes to the side
     */
    protected function sections($record) {
        return [];
    }

    /**
     * Ways to narrow the table down
     * @return array Each with a name and a function that takes the query, by key
     */
    protected function filters() {
        return [
            'active' => ['Active', fn($query) => $query->where('active', true)],
            'inactive' => ['Inactive', fn($query) => $query->where('active', false)],
        ];
    }

    /**
     * Where the public can see a record
     * @param \MrJohnMain\Nina\Models\Base $record Record
     * @return string|null
     */
    protected function viewUrl($record) {
        return null;
    }

    /**
     * Buttons above the table, or beside a record's form
     * @param \MrJohnMain\Nina\Models\Base [$record=null] Record, or null for the table
     * @return array From action()
     */
    protected function actions($record = null) {
        return [];
    }

    /**
     * Pages about the same record, such as a form and its responses
     * @param \MrJohnMain\Nina\Models\Base [$record=null] Record
     * @return array Each with a name, url and whether it is the current one
     */
    protected function tabs($record = null) {
        return [];
    }

    /**
     * What to save a new order with, for those that people put in order themselves
     * @return array|null Its url, and the name the IDs are sent under
     */
    protected function reorder() {
        return null;
    }

    /** Which records the table has */
    protected function query() {
        return $this->getClassName()::query();
    }

    /** A record from the address */
    protected function findRecord($id) {
        return $this->getClassName()::find($id) ?? abort(404);
    }

    protected function newRecord() {
        $class = $this->getClassName();

        return new $class();
    }

    protected function createRecord(array $input) {
        return $this->getClassName()::create($input);
    }

    protected function nameOf($record) {
        return $record->name;
    }

    protected function canCreate() {
        return \Illuminate\Support\Facades\Route::has('admin.' . $this->getRouteName() . '.create');
    }

    /**
     * Can Edit
     * @param \MrJohnMain\Nina\Models\Base $record Record
     * @return boolean
     */
    protected function canEdit($record) {
        return (bool) $record->can_edit;
    }

    /**
     * Can Delete
     * @param \MrJohnMain\Nina\Models\Base $record Record
     * @return boolean
     */
    protected function canDelete($record) {
        return (bool) $record->can_delete;
    }

    /** The address of one of this controller's own actions */
    protected function to($action, $record = null, array $more = []) {
        return route('admin.' . $this->getRouteName() . '.' . $action, array_merge(array_filter([$this->parent?->id, $record?->id]), $more));
    }

    /** Where a row of the table leads */
    protected function rowUrl($record) {
        return $this->canEdit($record) ? $this->to('edit', $record) : null;
    }

    protected function singular() {
        return $this->singular ?? \Str::singular($this->getCleanName());
    }

    protected function plural() {
        return $this->singular ? $this->getCleanName() : \Str::plural($this->getCleanName());
    }

    /** For the middle of a sentence, leaving alone what is in capitals anyway, such as FAQ */
    protected function inSentence($name) {
        return implode(' ', array_map(fn($word) => preg_match('/^[A-Z]{2}/', $word) ? $word : lcfirst($word), explode(' ', $name)));
    }

    protected function search($query, $term) {
        AdminSearch::matching($query, static::SEARCHED, $term);
    }

    /**
     * Show the table
     *
     * @return \Inertia\Response
     */
    public function index(Request $request) {
        $columns = $this->columns();
        $filters = $this->filters();
        $reorder = $this->reorder();
        $sortable = $reorder ? [] : array_column(array_filter($columns, fn($column) => $column['sortable'] ?? true), 'key');

        $search = static::SEARCHED && is_string($request->query('search')) ? trim($request->query('search')) : '';
        $filter = in_array($request->query('filter'), array_keys($filters), true) ? $request->query('filter') : null;
        $sort = in_array($request->query('sort'), $sortable, true) ? $request->query('sort') : ($reorder ? 'sequence' : $this->default_sort_column);
        $direction = in_array($request->query('direction'), ['asc', 'desc'], true) && !$reorder ? $request->query('direction') : ($reorder ? 'asc' : $this->default_sort_direction);

        $query = $this->query();

        if($search !== '') {
            $this->search($query, $search);
        }

        if($filter) {
            $filters[$filter][1]($query);
        }

        // Everything has to be there to be put in order
        $order = collect($columns)->firstWhere('key', $sort)['order'] ?? $query->qualifyColumn($sort);
        $records = $query->reorder($order, $direction)->orderBy($query->qualifyColumn('id'), $direction)->paginate($reorder ? max(1, (clone $query)->count()) : static::PER_PAGE)->withQueryString();

        return Inertia::render('RecordIndex', [
            'title' => $this->parent ? $this->plural() . ' for ' . $this->parent->name : $this->plural(),
            'noun' => $this->inSentence($this->singular()),
            'nouns' => $this->inSentence($this->plural()),
            'columns' => array_map(fn($column) => \Illuminate\Support\Arr::only(($reorder ? ['sortable' => false] : []) + $column, ['key', 'label', 'type', 'sortable', 'empty']), $columns),
            'filters' => collect($filters)->map(fn($filter, $key) => ['key' => $key, 'name' => $filter[0]])->values(),
            'state' => ['search' => $search, 'filter' => $filter, 'sort' => $sort, 'direction' => $direction],
            'searchable' => (bool) static::SEARCHED,
            'reorder' => $search === '' && !$filter ? $reorder : null,
            'actions' => $this->actions(),
            'tabs' => $this->tabs(),
            'back' => $this->back(),
            'urls' => ['index' => $request->url(), 'create' => $this->canCreate() ? $this->to('create') : null],
            'records' => $records->through(fn($record) => [
                'id' => $record->id,
                'name' => (string) $this->nameOf($record),
                'cells' => collect($columns)->mapWithKeys(fn($column) => [$column['key'] => $this->cell($record, $column)]),
                'url' => $this->rowUrl($record),
                'delete' => $this->deleteUrl($record),
                'deleteWarning' => $this->deleteUrl($record) ? $this->deleteWarning($record) : null,
                'actions' => $this->rowActions($record),
            ]),
        ]);
    }

    /** Where a table or form leads back to, as [name, url] */
    protected function back() {
        return null;
    }

    /** A small picture for the table, or null. Its query needs to load images, and media if it has them */
    protected function thumbnail($record) {
        $has_picture = $record->images->isNotEmpty() || ($record->relationLoaded('media') && $record->media->isNotEmpty());

        return $has_picture ? route($this->getRouteName() . '.thumbnail', $record->id) : null;
    }

    protected function rowActions($record) {
        return [];
    }

    protected function deleteUrl($record) {
        return \Illuminate\Support\Facades\Route::has('admin.' . $this->getRouteName() . '.destroy') && $this->canDelete($record) ? $this->to('destroy', $record) : null;
    }

    protected function cell($record, $column) {
        $value = $column['value'] ?? $column['key'];
        $value = $value instanceof \Closure ? $value($record) : $record->$value;

        return match($column['type'] ?? 'text') {
            'date', 'datetime' => $value ? \Carbon\Carbon::parse($value)->toIso8601String() : null,
            'boolean' => (bool) $value,
            default => $value,
        };
    }

    /**
     * Create action
     *
     * @return \Inertia\Response
     */
    public function create(Request $request) {
        return $this->form($this->newRecord());
    }

    /**
     * Edit action
     *
     * @return \Inertia\Response
     */
    public function edit(Request $request, $id) {
        $record = $this->findRecord($id);

        abort_unless($this->canEdit($record), 403);

        return $this->form($record);
    }

    /** The addresses that content used to be edited at */
    public function fullCreate(Request $request) {
        return redirect()->to($this->to('create'));
    }

    public function fullEdit(Request $request, $id) {
        return redirect()->to($this->to('edit', $this->findRecord($id)));
    }

    /**
     * Most have nothing to see that the form does not have
     *
     * @return \Illuminate\Http\RedirectResponse|\Inertia\Response
     */
    public function show(Request $request, $id) {
        return redirect()->to($this->to('edit', $this->findRecord($id)));
    }

    protected function form($record) {
        return Inertia::render('RecordForm', [
            'title' => $record->exists ? (string) $this->nameOf($record) : 'New ' . $this->inSentence($this->singular()),
            'exists' => $record->exists,
            'hidden' => array_filter(['id' => $record->id, 'identifier' => method_exists($record, 'getIdentifierAttribute') ? $record->identifier : null]) + $this->hidden($record),
            'sections' => array_values(array_filter($this->sections($record), fn($section) => $section && ($section['fields'] || !empty($section['note'])))),
            'updated' => $record->exists ? $record->updated_at?->toIso8601String() : null,
            'actions' => $record->exists ? $this->actions($record) : [],
            'tabs' => $record->exists ? $this->tabs($record) : [],
            'deleteWarning' => $record->exists ? $this->deleteWarning($record) : null,
            'back' => $this->parent ? [$this->plural(), $this->to('index')] : ($this->back() ?? [$this->plural(), $this->to('index')]),
            'urls' => [
                'index' => $this->to('index'),
                'save' => $record->exists ? $this->to('update', $record) : $this->to('store'),
                'delete' => $record->exists ? $this->deleteUrl($record) : null,
                'view' => $record->exists ? $this->viewUrl($record) : null,
            ],
        ]);
    }

    /** What else deleting a record does, said before it is deleted */
    protected function deleteWarning($record) {
        return null;
    }

    /** Anything else to send with a form */
    protected function hidden($record) {
        return [];
    }

    /**
     * The fields the site's nina.json adds. Only admins' are saved
     * @param \MrJohnMain\Nina\Models\Base $record Record
     * @return array|null Section
     */
    protected function siteFields($record) {
        return request()->user()->isAdmin() ? ['title' => 'More details', 'fields' => $this->parameterFields($record)] : null;
    }

    /** Which members-only categories someone can see */
    protected function categories($record) {
        return ['title' => 'Categories', 'aside' => true, 'fields' => [
            $this->field('all_categories', 'All categories', 'switch', (bool) $record->all_categories),
            $this->field('category_id', 'Only these', 'choices', $record->categories->pluck('id'), ['options' => $this->options(\MrJohnMain\Nina\Models\Category::orderBy('hierarchical_name')->pluck('hierarchical_name', 'id')), 'when' => ['field' => 'all_categories', 'in' => [false]]]),
        ]];
    }

    /** What most records have besides their own fields */
    protected function activeSection($record, $help = null, $default = false) {
        return ['title' => 'Publishing', 'aside' => true, 'fields' => [$this->field('active', 'Active', 'switch', $record->exists ? (bool) $record->active : $default, ['help' => $help])]];
    }

    /** A name, and the reference that follows it until someone changes it */
    protected function nameFields($record, $name = 'Name', $help = null) {
        return [
            $this->field('name', $name, 'text', $record->name, ['required' => true]),
            $this->field('reference', 'Reference', 'text', $record->reference, ['required' => true, 'help' => $help, 'slugOf' => $record->exists ? null : 'name']),
        ];
    }

    /**
     * Store action
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request) {
        $request = resolve($this->getRequestClassName());
        $this->validateParameters($request, $this->newRecord());

        $record = \DB::transaction(fn() => $this->createRecord($this->input($request)));

        return $this->saved($request, 'created', fn() => redirect()->to($this->afterSaving($record)));
    }

    /**
     * Update action
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id) {
        $request = resolve($this->getRequestClassName());
        $record = $this->findRecord($id);

        abort_unless($this->canEdit($record), 403);
        $this->validateParameters($request, $record);

        \DB::transaction(fn() => $record->update($this->input($request)));

        return $this->saved($request, 'updated', fn() => redirect()->to($this->afterSaving($record)));
    }

    /**
     * Destroy action
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, $id) {
        $record = $this->findRecord($id);

        abort_unless($this->canDelete($record), 403);

        $record->delete();

        return $this->saved($request, 'deleted', fn() => redirect()->to($this->to('index')));
    }

    protected function afterSaving($record) {
        return $this->canEdit($record) ? $this->to('edit', $record) : $this->to('index');
    }

    /**
     * Put records in the order they were sent in
     * @param array $ids IDs
     * @return \Illuminate\Http\JsonResponse
     */
    protected function saveOrder($ids) {
        abort_unless(is_array($ids) && $ids, 403);

        foreach(array_values($ids) as $index => $id) {
            $this->query()->whereKey($id)->update(['sequence' => $index + 1]);
        }

        return $this->sendSuccess('The order has been saved');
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
     * What to write to a record
     * @param \Illuminate\Http\Request $request Request
     * @return array
     */
    protected function input($request) {
        return $request->all();
    }

    /** Scripts other than the panel's get JSON, as they do from every other controller */
    protected function saved($request, $what, callable $redirect) {
        $message = $this->singular() . ' ' . $what;

        return $request->inertia() || !($request->ajax() || $request->expectsJson()) ? $redirect()->with('message', $message) : $this->sendSuccess($message);
    }
}
