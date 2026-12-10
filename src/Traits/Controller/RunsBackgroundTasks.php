<?php

namespace MrJohnMain\Nina\Traits\Controller;

use MrJohnMain\Nina\Jobs\RunBackgroundTask;
use MrJohnMain\Nina\Library\BackgroundTask;
use Symfony\Component\HttpFoundation\HeaderUtils;

/**
 * For controllers starting slow work, which answer straight away on a site with no queue
 * workers, and otherwise show a page that waits for it.
 */
trait RunsBackgroundTasks {

    /**
     * @param \Illuminate\Http\Request $request Request
     * @param \MrJohnMain\Nina\Library\BackgroundTask $task Task
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function runTask($request, BackgroundTask $task)
    {
        RunBackgroundTask::dispatch($task);

        $task = BackgroundTask::find($task->id);

        if($task->isFinished()) {
            return $this->taskResponse($task);
        }

        if($request->expectsJson()) {
            return response()->json(['pending' => true, 'status' => route('task.show', $task->id)], 202);
        }

        $view = view()->exists('task.wait') ? view('task.wait') : view('nina::task.wait');

        return $view->with('title', 'Working on it')->with('task', $task);
    }

    /**
     * What a handler returned, as a response, which also removes the task's files
     * @param \MrJohnMain\Nina\Library\BackgroundTask $task Task
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function taskResponse(BackgroundTask $task)
    {
        $result = $task->get('result');

        try {
            return match(true) {
                isset($result['download']) => response(file_get_contents($task->directory() . '/' . $result['download']), 200, [
                    'Content-Type' => 'application/octet-stream',
                    'Content-Disposition' => HeaderUtils::makeDisposition('attachment', $result['filename']),
                ]),
                isset($result['json']) => response()->json(json_decode(file_get_contents($task->directory() . '/' . $result['json']), true)),
                isset($result['json_error']) => response()->json(['message' => $result['json_error']], 422),
                isset($result['abort']) => abort($result['abort'], $result['error']),
                isset($result['flash_error']) => redirect($result['redirect'])->withError($result['flash_error']),
                isset($result['error']) => redirect($result['redirect'])->withErrors(['file' => $result['error']]),
                isset($result['message']) => redirect($result['redirect'])->with('message', $result['message']),
                default => redirect($result['redirect']),
            };
        }
        finally {
            $task->delete();
        }
    }
}
