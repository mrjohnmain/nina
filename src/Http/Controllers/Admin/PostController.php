<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Post;

class PostController extends Controller
{
    /**
     * Resend
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function quick(Request $request)
    {
        return view('nina::admin.post.quick')
                        ->with('post', new Post);
    }
}
