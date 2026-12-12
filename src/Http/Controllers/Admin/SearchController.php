<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\AdminSearch;

class SearchController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Search
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $term = is_string($request->query('search_term')) ? trim($request->query('search_term')) : '';

        return $this->sendResponse($term === '' ? [] : AdminSearch::find($term, $request->user()));
    }
}
