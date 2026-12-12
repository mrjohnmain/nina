<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\FormResponse;

/**
 * Every form's responses together.
 */
class ResponseController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\ListsResponses;

    protected $title = 'Form Response';

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function columns() {
        $columns = $this->responseColumns();

        array_splice($columns, 1, 0, [['key' => 'form', 'label' => 'Form', 'sortable' => false, 'value' => fn($response) => $response->form?->name]]);

        return $columns;
    }

    protected function getClassName() {
        return FormResponse::class;
    }

    protected function query() {
        return parent::query()->whereHas('form')->with('form', 'responseValues');
    }
}
