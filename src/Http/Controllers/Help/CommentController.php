<?php

namespace MrJohnMain\Nina\Http\Controllers\Help;

use Illuminate\Http\Request;

class CommentController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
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

            return view('nina::help.comment.create')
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
    public function store(Request $request, $help_id)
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

                return redirect()->route('help.show', $help->id)->with('message', 'Ticket comment created');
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
        if($help = \MrJohnMain\Nina\Models\Help::find($help_id)) {

            if($comment = \MrJohnMain\Nina\Models\HelpComment::find($comment_id)) {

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
