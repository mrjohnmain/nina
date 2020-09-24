<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait PublishDate {

    /**
     * Show publish date
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $reference)
    {
        if($publish_date = \MrJohnMain\Nina\Models\PublishDate::where('reference', $reference)->first()) {

            $view = view()->exists($this->type . '.publish-date.show') ? view($this->type . '.publish-date.show') : view('nina::' . $this->type . '.publish-date.show');

            return $view->with('title', $publish_date->published_at->format('F Y'))
                        ->with('filter', $publish_date->published_at->format('F Y'))
                        ->with(\Str::plural($this->type), \MrJohnMain\Nina\Library\PublishDate::visibleRecords($this->type, $publish_date));
        }

        abort(404);
    }
}