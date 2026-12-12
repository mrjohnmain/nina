<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\AdminPages;
use MrJohnMain\Nina\Library\SiteFile;

class SiteController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show a page the site has added with a view
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $key)
    {
        $page = AdminPages::find($key) ?? abort(404);

        abort_unless(AdminPages::allows($page, $request->user()), 403);

        return view('nina::admin.site.show')
                    ->with('title', $page->name)
                    ->with('page_view', $page->view)
                    ->with('page_data', empty($page->data) ? [] : (array) SiteFile::run($page->data));
    }
}
