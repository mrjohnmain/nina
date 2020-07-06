<?php

namespace MrJohnMain\Nina\Traits\Controller;

use Illuminate\Http\Request;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Category {

    /**
     * Show category
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $category_references)
    {
        $references = collect(explode('/', $category_references));

        if($references->isEmpty())
            return redirect()->route('home');

        $record_reference = $references->last();

        $record = $this->findRecord($record_reference);

        if($record && $record->can_view) {
            return redirect()->route($this->type . '.category.show', $category_references);
        }

        $categories = collect([]);

        foreach($references as $category_reference) {
            if($category = \MrJohnMain\Nina\Models\Category::where('reference', $category_reference)->first()) {
                if(!$category->can_view || !$category->isType($this->type)) {
                    return redirect()->route('home');
                }

                if($categories->isEmpty() || $categories->last()->children()->pluck('categories.id')->contains($category->id)) {
                    $categories->push($category);
                }
                else {
                    return redirect()->route('home');
                }
            }
        }

        $base_category = $categories->last();

        $view = view()->exists($this->type . '.category.index') ? view($this->type . '.category.index') : view('nina::' . $this->type . '.category.index');

        return $view->with('title', $base_category->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with(\Str::plural($this->type), $base_category->displayRecordsHierarchy($this->type)->simplePaginate(15));
    }

    /**
     * Show record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $category_references)
    {
        $references = collect(explode('/', $category_references));

        if($references->isEmpty())
            return redirect()->route('home');

        $record_reference = $references->pop();

        $record = $this->findRecord($record_reference);

        if(!$record)
            return redirect()->route('home');

        $categories = collect([]);

        foreach(explode('/', $category_references) as $category_reference) {
            if($category = \MrJohnMain\Nina\Models\Category::where('reference', $category_reference)->first()) {
                if(!$category->can_view || !$category->isType($this->type)) {
                    return redirect()->route('home');
                }

                if($categories->isEmpty() || $categories->last()->children()->pluck('categories.id')->contains($category->id)) {
                    $categories->push($category);
                }
                else {
                    return redirect()->route('home');
                }
            }
        }

        $base_category = $categories->last();

        if(!$base_category->displayRecords($this->type)->pluck(\Str::plural($this->type) . '.id')->contains($record->id))
            return redirect()->route('home');

        $view = view()->exists($this->type . '.category.show') ? view($this->type . '.category.show') : view('nina::' . $this->type . '.category.show');

        return $view->with('title', $record->name)
                    ->with('categories', $categories)
                    ->with('base_category', $base_category)
                    ->with($this->type, $record);
    }

    /*
     * Find record
     * @param string $reference Reference
     * @return \MrJohnMain\Nina\Models\Base
     */
    protected function findRecord($reference) {
        return forward_static_call(['\MrJohnMain\Nina\Models\\' . ucwords($this->type), 'findByReference'], $reference);
    }
}