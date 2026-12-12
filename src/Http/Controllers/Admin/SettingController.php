<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class SettingController extends ResourceController
{
    protected const SEARCHED = ['key', 'value'];

    protected const TYPES = ['text' => 'Text', 'textarea' => 'Rich text', 'checkbox' => 'On or off'];

    protected $default_sort_column = 'key';

    protected function filters() {
        return [];
    }

    protected function nameOf($setting) {
        return $setting->key;
    }

    protected function columns() {
        return [
            ['key' => 'key', 'label' => 'Name'],
            ['key' => 'value', 'label' => 'Value', 'sortable' => false, 'value' => fn($setting) => $setting->checkbox ? ($setting->value ? 'On' : 'Off') : \Str::limit(strip_tags((string) $setting->value), 80)],
            ['key' => 'type', 'label' => 'Kind', 'value' => fn($setting) => self::TYPES[$setting->type] ?? $setting->type],
        ];
    }

    protected function sections($setting) {
        return [['title' => 'Setting', 'fields' => $setting->exists ? [
            $this->field('value', 'Value', $setting->checkbox ? 'switch' : ($setting->textarea ? 'richtext' : 'text'), $setting->checkbox ? (bool) $setting->value : $setting->value),
        ] : [
            $this->field('key', 'Name', 'text', '', ['required' => true, 'help' => 'What the site\'s code asks for. Its value comes next.']),
            $this->field('type', 'Kind', 'select', 'text', ['options' => $this->options(self::TYPES), 'required' => true]),
        ]]];
    }

    /**
     * Only its value can change
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $setting = $this->findRecord($id);
        $setting->update(['value' => $request->value]);

        return $this->saved($request, 'updated', fn() => redirect()->to($this->afterSaving($setting)));
    }
}
