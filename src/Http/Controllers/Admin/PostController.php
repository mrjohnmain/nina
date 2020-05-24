<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Http\Requests\Post as PostRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the post dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.post.index')
                    ->with('title', 'Posts')
                    ->with('posts', Post::orderBy('name', 'asc')->get());
    }

    /**
     * Show the post list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.post.list')
                    ->with('posts', Post::orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.post.create')
                    ->with('title', 'Create New Post')
                    ->with('post', new \MrJohnMain\Nina\Models\Post);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(PostRequest $request)
    {
        if($post = Post::create($request->all())) {
            $post->categories()->sync(array_filter($request->category_id) ?: []);
            $post->saveImages($request);

            return $this->sendSuccess('The Post has been created');
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $post_id)
    {
        if($post = Post::find($post_id)) {
            return view('nina::admin.post.show')
                        ->with('title', 'Editing ' . $post->name)
                        ->with('post', $post);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $post_id)
    {
        if($post = Post::find($post_id)) {
            return view('nina::admin.post.edit')
                        ->with('title', 'Editing ' . $post->name)
                        ->with('post', $post);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(PostRequest $request, $post_id)
    {
        if($post = Post::find($post_id)) {

            if($post->update($request->all())) {
                $post->categories()->sync(array_filter($request->category_id) ?: []);
                $post->saveImages($request);

                return $this->sendSuccess('The Post has been updated');
            }

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $post_id)
    {
        if($post = Post::find($post_id)) {
            $post->delete();

            return $this->sendSuccess('The Post has been deleted');
        }

        abort(404);
    }
}
