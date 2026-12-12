<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class UrlController extends Controller
{
    protected $title = 'Short Link';

    protected $default_sort_column = 'code';

    /**
     * Get query for datatables selection
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function query() {
        return parent::query()->withCount('logs');
    }

    /**
     * Get datatables
     * @return \Yajra\DataTables\DataTableAbstract
     */
    protected function datatables() {
        return parent::datatables()->addColumn('full_url', fn($url) => $url->full_url);
    }
}
