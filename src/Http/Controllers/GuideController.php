<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Routing\Controller;

/**
 * A site's guide or documentation, as pages listed in nina.guide.pages, with views in guide/.
 */
class GuideController extends Controller
{
    public function show($page = null)
    {
        $pages = config('nina.guide.pages', []);
        $slugs = array_keys($pages);
        $page = $page ?? ($slugs[0] ?? null);

        if(!isset($pages[$page])) {
            abort(404);
        }

        $position = array_search($page, $slugs);

        return view('guide.' . $page)
                    ->with('title', $pages[$page] . ' | Guide')
                    ->with('heading', $pages[$page])
                    ->with('pages', $pages)
                    ->with('page', $page)
                    ->with('previous', $slugs[$position - 1] ?? null)
                    ->with('next', $slugs[$position + 1] ?? null);
    }
}
