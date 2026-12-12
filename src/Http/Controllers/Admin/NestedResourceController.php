<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

/**
 * Records that belong to another, whose ID comes before theirs in the address.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
abstract class NestedResourceController extends ResourceController
{
    /** Class of what they belong to */
    protected const PARENT = null;

    /** Name of the parent's relation to these */
    protected const RELATION = null;

    protected function getClassName() {
        return get_class($this->parent->{static::RELATION}()->getRelated());
    }

    protected function query() {
        return $this->parent->{static::RELATION}()->getQuery();
    }

    protected function findRecord($id) {
        return $this->parent->{static::RELATION}()->findOrFail($id);
    }

    protected function createRecord(array $input) {
        return $this->parent->{static::RELATION}()->create($input);
    }

    /** Whoever can change the parent can change these */
    protected function canEdit($record) {
        return (bool) $this->parent->can_edit;
    }

    protected function canDelete($record) {
        return (bool) $this->parent->can_edit;
    }

    protected function under($parent_id) {
        $this->parent = static::PARENT::findOrFail($parent_id);

        abort_unless($this->parent->can_edit, 403);
    }

    public function index(Request $request, $parent_id = null) {
        $this->under($parent_id);

        return parent::index($request);
    }

    public function create(Request $request, $parent_id = null) {
        $this->under($parent_id);

        return parent::create($request);
    }

    public function store(Request $request, $parent_id = null) {
        $this->under($parent_id);

        return parent::store($request);
    }

    public function show(Request $request, $parent_id, $id = null) {
        $this->under($parent_id);

        return parent::show($request, $id);
    }

    public function edit(Request $request, $parent_id, $id = null) {
        $this->under($parent_id);

        return parent::edit($request, $id);
    }

    public function update(Request $request, $parent_id, $id = null) {
        $this->under($parent_id);

        return parent::update($request, $id);
    }

    public function destroy(Request $request, $parent_id, $id = null) {
        $this->under($parent_id);

        return parent::destroy($request, $id);
    }
}
