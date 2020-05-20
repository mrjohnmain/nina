<?php

namespace MrJohnMain\Nina\Http\Controllers\Product;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Category;
use Illuminate\Support\Facades\Validator;

class CategoryController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Level one category
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function levelOne(Request $request, $level_one_id)
    {
        if(is_numeric($level_one_id))
            $level_one_category = Category::find($level_one_id);
        else
            $level_one_category = Category::findByReference($level_one_id);

        if($level_one_category) {

            $view = view()->exists('product.category.index') ? view('product.category.index') : view('nina::product.category.index');

            return $view->with('title', $level_one_category->name)
                        ->with('category', $level_one_category)
                        ->with('products', $level_one_category->activeProducts()->simplePaginate(15))
        }

        abort(404);
    }

    /**
     * Level two category
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function levelTwo(Request $request, $level_one_id, $level_two_id)
    {
        if(is_numeric($level_one_id))
            $level_one_category = Category::find($level_one_id);
        else
            $level_one_category = Category::findByReference($level_one_id);

        if($level_one_category) {

            if(is_numeric($level_two_id))
                $level_two_category = Category::find($level_two_id);
            else
                $level_two_category = Category::findByReference($level_two_id);

            if($level_two_category)

                $view = view()->exists('product.category.level-two') ? view('product.category.level-two') : view('nina::product.category.level-two');

                return $view->with('title', $level_one_category->name . ' | ' . $level_two_category->name)
                            ->with('level_one_category', $level_one_category)
                            ->with('level_two_category', $level_two_category)
                            ->with('category', $level_two_category)
                            ->with('products', $level_two_category->activeProducts()->simplePaginate(15))
            }
        }

        abort(404);
    }

    /**
     * Level three category
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function levelThree(Request $request, $level_one_id, $level_two_id, $level_three_id)
    {
        if(is_numeric($level_one_id))
            $level_one_category = Category::find($level_one_id);
        else
            $level_one_category = Category::findByReference($level_one_id);

        if($level_one_category) {

            if(is_numeric($level_two_id))
                $level_two_category = Category::find($level_two_id);
            else
                $level_two_category = Category::findByReference($level_two_id);

            if($level_two_category)

                if(is_numeric($level_three_id))
                    $level_three_category = Category::find($level_three_id);
                else
                    $level_three_category = Category::findByReference($level_three_id);

                if($level_three_category)

                    $view = view()->exists('product.category.level-three') ? view('product.category.level-three') : view('nina::product.category.level-three');

                    return $view->with('title', $level_one_category->name . ' | ' . $level_two_category->name . ' | ' . $level_three_category->name)
                                ->with('level_one_category', $level_one_category)
                                ->with('level_two_category', $level_two_category)
                                ->with('level_three_category', $level_three_category)
                                ->with('category', $level_three_category)
                                ->with('products', $level_three_category->activeProducts()->simplePaginate(15))
                }
            }
        }

        abort(404);
    }
}
