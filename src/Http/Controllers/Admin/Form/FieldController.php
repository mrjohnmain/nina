<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Form;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Http\Controllers\Admin\NestedResourceController;

class FieldController extends NestedResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\TabsOfForm;

    protected const PARENT = \MrJohnMain\Nina\Models\Form::class;

    protected const RELATION = 'fields';

    protected const TYPES = ['text' => 'One line', 'textarea' => 'Several lines', 'checkbox' => 'Tick box'];

    protected function getRouteName() {
        return 'form.field';
    }

    protected function getRequestClassName() {
        return \MrJohnMain\Nina\Http\Requests\Form\Field::class;
    }

    protected function back() {
        return ['Forms', route('admin.form.index')];
    }

    protected function tabs($field = null) {
        return $field ? [] : $this->tabsOf($this->parent, 'Fields');
    }

    protected function reorder() {
        return ['url' => route('admin.form.field.sort', $this->parent->id), 'name' => 'field'];
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'type', 'label' => 'Kind', 'value' => fn($field) => self::TYPES[$field->type] ?? $field->type],
            ['key' => 'required', 'label' => 'Required', 'type' => 'boolean'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($field) {
        $only_for_text = ['when' => ['field' => 'type', 'in' => ['text']]];

        return [
            ['title' => 'Field', 'fields' => [
                ...$this->nameFields($field),
                // Without one, its type is what kind of record it is
                $this->field('type', 'Kind', 'select', $field->exists ? $field->type : 'text', ['options' => $this->options(self::TYPES), 'required' => true]),
                $this->field('placeholder', 'Placeholder', 'text', $field->placeholder, ['help' => 'Shown until someone types something.']),
                $this->field('email', 'Must be an email address', 'switch', (bool) $field->email, $only_for_text),
                $this->field('numeric', 'Must be a number', 'switch', (bool) $field->numeric, $only_for_text),
            ]],
            ['title' => 'Publishing', 'aside' => true, 'fields' => [
                $this->field('active', 'Active', 'switch', $field->exists ? (bool) $field->active : true),
                $this->field('required', 'Required', 'switch', (bool) $field->required),
            ]],
        ];
    }

    /** Its column cannot be null, which is what an empty one is sent as */
    protected function input($request) {
        return ['placeholder' => (string) $request->placeholder] + parent::input($request);
    }

    protected function afterSaving($field) {
        return $this->to('index');
    }

    /**
     * Sort the fields
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function sort(Request $request, $form_id) {
        $this->under($form_id);

        return $this->saveOrder($request->field);
    }
}
