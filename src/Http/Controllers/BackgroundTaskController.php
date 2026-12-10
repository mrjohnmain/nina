<?php

namespace MrJohnMain\Nina\Http\Controllers;

use MrJohnMain\Nina\Library\BackgroundTask;
use MrJohnMain\Nina\Traits\Controller\RunsBackgroundTasks;

class BackgroundTaskController extends Controller
{
    use RunsBackgroundTasks;

    /**
     * Whether a task has finished
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $task = $this->ownTask($id);

        return response()->json(['finished' => $task->isFinished(), 'result' => route('task.result', $task->id)]);
    }

    /**
     * What a finished task produced
     *
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function result($id)
    {
        $task = $this->ownTask($id);

        if(!$task->isFinished()) {
            abort(409, 'That is not ready yet');
        }

        return $this->taskResponse($task);
    }

    protected function ownTask($id): BackgroundTask
    {
        $task = BackgroundTask::find($id);

        if(!$task || $task->get('user_id') !== \Auth::id()) {
            abort(404);
        }

        return $task;
    }
}
