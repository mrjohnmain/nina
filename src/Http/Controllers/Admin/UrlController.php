<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Library\Component;

class UrlController extends ResourceController
{
    protected const SEARCHED = ['code', 'url'];

    protected $title = 'Short Link';

    protected $default_sort_column = 'code';

    protected function query() {
        return Component::enabled('log') ? parent::query()->withCount('logs') : parent::query();
    }

    protected function filters() {
        return [];
    }

    protected function nameOf($url) {
        return $url->code;
    }

    protected function columns() {
        return [
            ['key' => 'code', 'label' => 'Code'],
            ['key' => 'full_url', 'label' => 'Short link', 'type' => 'link', 'sortable' => false, 'value' => fn($url) => [$url->full_url, $url->full_url]],
            ['key' => 'url', 'label' => 'Goes to'],
            // They are only counted with the log component
            ...(Component::enabled('log') ? [['key' => 'logs_count', 'label' => 'Used', 'type' => 'number', 'order' => 'logs_count']] : []),
        ];
    }

    protected function sections($url) {
        return [['title' => 'Short link', 'fields' => [
            $this->field('url', 'Goes to', 'url', $url->url, ['required' => true]),
            $this->field('code', 'Code', 'text', $url->code, ['help' => $url->exists ? 'Links that use the old code stop working if this is changed.' : 'One is made up if this is empty.']),
        ]]];
    }

    protected function viewUrl($url) {
        return $url->full_url;
    }
}
