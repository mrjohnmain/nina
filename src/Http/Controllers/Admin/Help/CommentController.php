<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Help;

use MrJohnMain\Nina\Models\Help;
use MrJohnMain\Nina\Models\HelpComment;
use MrJohnMain\Nina\Http\Requests\HelpComment as HelpCommentRequest;
use Illuminate\Http\Request;

class CommentController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the comment listing
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $help_id)
    {
        if($help = Help::find($help_id)) {
            return view('nina::admin.help.comment.index')
                            ->with('title', $help->title . ' Layers')
                            ->with('help', $help);
        }

        abort(404);
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $help_id)
    {
        if($help = \MrJohnMain\Nina\Models\Help::find($help_id)) {

            if(!$help->isAuthorised())
                abort(403);

            return view('nina::admin.help.comment.create')
                            ->with('title', 'Create Ticket Comment')
                            ->with('help', $help);
        }

        abort(404);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(HelpCommentRequest $request, $help_id)
    {
        if($help = \MrJohnMain\Nina\Models\Help::find($help_id)) {

            if(!$help->isAuthorised())
                abort(403);

            $input = [
                'content' => $request->content,
            ];

            if($comment = $help->comments()->create($input)) {
                if($request->hasFile('file')) {
                    $comment->saveFile($request->file('file'));
                }

                return redirect()->route('admin.help.show', $help->id)->with('message', 'Ticket comment created');
            }
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $help_id, $comment_id)
    {
        return redirect()->route('admin.help.comment.edit', [$help_id, $comment_id]);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $help_id, $comment_id)
    {
        if($help = Help::find($help_id)) {

            if($comment = HelpComment::find($comment_id)) {

                if(!$comment->isAuthorised())
                    abort(403);

                return $this->sendResponse($comment->attributesToArray());

            }

        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(HelpCommentRequest $request, $help_id, $comment_id)
    {
        if($help = Help::find($help_id)) {

            if($comment = HelpComment::find($comment_id)) {

                if(!$comment->isAuthorised())
                    abort(403);

                if($comment->update($request->all()))
                    return $this->sendResponse($comment->attributesToArray());

                return $this->sendFailure();
            }

        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $help_id, $comment_id)
    {
        if($help = Help::find($help_id)) {

            if($comment = HelpComment::find($comment_id)) {

                if(!$comment->isAuthorised())
                    abort(403);

                $comment->delete();

                return $this->sendSuccess('The comment has been deleted');
            }

        }

        abort(404);
    }

    /**
     * Download associated file
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function download(Request $request, $help_id, $comment_id)
    {
        if($help = \MrJohnMain\Nina\Models\Help::find($help_id)) {

            if($comment = \MrJohnMain\Nina\Models\HelpComment::find($comment_id)) {

                if(!$comment->isAuthorised())
                    abort(403);

                if(!$comment->hasFile())
                    abort(404);

                return response()->download($comment->path, $comment->clean_filename);
            }
        }

        abort(404);
    }
}
