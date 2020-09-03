<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Tag {

    /**
     * Show tag
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $tag_name)
    {
        $view = view()->exists($this->type . '.tag.show') ? view($this->type . '.tag.show') : view('nina::' . $this->type . '.tag.show');

        return $view->with('title', $tag_name)
                    ->with('tag_name', $tag_name)
                    ->with(\Str::plural($this->type), \MrJohnMain\Nina\Library\Tag::displayRecords($this->type, $tag_name));
    }
}