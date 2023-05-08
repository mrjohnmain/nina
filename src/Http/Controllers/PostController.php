<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use MrJohnMain\Nina\Models\Post;

class PostController extends Controller
{
    /**
     * Post index page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $view = view()->exists('post.index') ? view('post.index') : view('nina::post.index');

        return $view->with('title', config('nina.sections.post', 'Posts'))
                    ->with('posts', Post::visible()->orderBy('published_at', 'desc')->simplePaginate(15));
    }

    /**
     * Show post
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id)
    {
        if(is_numeric($id)) {
            $post = Post::find($id);
        }
        else {
            $post = Post::findByReference($id);
        }

        if($post) {

            if($post->is_visible || ($request->preview && $post->can_preview)) {

                $post->flagViewed();

                $view = view()->exists('post.show') ? view('post.show') : view('nina::post.show');

                return $view->with('title', $post->name)
                            ->with('post', $post)
                            ->with('categories', $post->category_hierarchy);
            }

            abort(403);
        }

        abort(404);
    }
}
