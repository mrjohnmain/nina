<?php

namespace MrJohnMain\Nina\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;
use MrJohnMain\Nina\Helpers\User;
use MrJohnMain\Nina\Library\BackgroundTask;
use Throwable;

class RunBackgroundTask implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public $tries = 1;

    public $timeout;

    protected string $task_id;

    public function __construct(BackgroundTask $task)
    {
        $user = User::model()::find($task->get('user_id'));

        $this->onConnection(config('nina.tasks.connection'));
        $this->onQueue(config(($user?->plan()['priority'] ?? false) ? 'nina.tasks.priority-queue' : 'nina.tasks.queue'));
        $this->timeout = config('nina.tasks.timeout');
        $this->task_id = $task->id;
    }

    public function handle(): void
    {
        $task = BackgroundTask::find($this->task_id);

        if(!$task) {
            return;
        }

        // Anything creating records takes its owner from whoever is logged in, and a worker has nobody
        $user = User::model()::find($task->get('user_id'));
        $previous = Auth::user();
        Auth::setUser($user);

        try {
            $task->finish(app(config('nina.tasks.handlers.' . $task->get('type')))->handle($task, $user));
        }
        catch(Throwable $exception) {
            report($exception);
            $task->fail($task->get('options')['failure'] ?? 'That could not be done. Please try again.');
        }
        finally {
            $previous ? Auth::setUser($previous) : Auth::forgetUser();
        }
    }

    /*
     * Handle a job killed by a timeout or worker crash, so that the page waiting on it can stop
     */
    public function failed(): void
    {
        BackgroundTask::find($this->task_id)?->fail('That took too long. Please try again, or try something simpler.');
    }
}
