# Background tasks

For work too slow for a web request, such as generating a file. On a site with no queue workers it
happens during the request, so a site does not have to run workers until it is needed.

## Writing a task

### 1. A handler

```php
namespace App\Services;

use MrJohnMain\Nina\Library\BackgroundTask;

class ExportRunner
{
    public function handle(BackgroundTask $task, $user): array
    {
        $design = $task->get('options')['design'];
        $path = $task->directory().'/design.pes';

        // ... slow work, writing into $path ...

        return ['download' => 'design.pes', 'filename' => 'my-design.pes'];
    }
}
```

The logged-in user is set to the task's owner while it runs. The task's directory is the only place
that survives between the request and the worker.

### 2. Register it

```php
// config/nina.php
'tasks' => [
    'handlers' => [
        'export' => \App\Services\ExportRunner::class,
    ],
],
```

### 3. Start it from a controller

```php
use MrJohnMain\Nina\Library\BackgroundTask;
use MrJohnMain\Nina\Traits\Controller\RunsBackgroundTasks;

class ExportController extends Controller
{
    use RunsBackgroundTasks;

    public function store(Request $request)
    {
        $task = BackgroundTask::create('export', $request->user()->id, ['design' => $request->design]);

        return $this->runTask($request, $task);
    }
}
```

`runTask` answers the right way for each situation:

| Situation | Response |
| --- | --- |
| Finished already, as on `sync` | The result, straight away |
| Still running, for a page | A waiting page that checks until done. Replace it with `resources/views/task/wait.blade.php` |
| Still running, for AJAX | A 202, with the address to check for its status |

## What a handler returns

| Key | Response |
| --- | --- |
| `download`, with `filename` | Downloads that file from the task's directory |
| `json` | Returns that file from the task's directory as JSON |
| `json_error` | A 422, with that message |
| `abort`, with `error` | That HTTP error |
| `flash_error`, with `redirect` | Redirects with that error message |

If the handler throws, the task fails, with `options['failure']` or a general message shown to the
person. The exception is reported as usual.

## Running workers

```bash
NINA_TASK_CONNECTION=background
```

```bash
php artisan make:queue-table
php artisan migrate
php artisan queue:work background --queue=background-priority,background --timeout=300
```

| Setting | What it does |
| --- | --- |
| `nina.tasks.connection` | `sync` or `background` |
| `nina.tasks.queue` | The normal queue |
| `nina.tasks.priority-queue` | For people on a plan with `priority`, if a worker listens to it first |
| `nina.tasks.timeout` | Seconds before a task is abandoned |

Workers and the web server must share the task directory. `php artisan nina:prune-tasks` runs hourly
through the schedule, removing results nobody collected and work a crashed worker abandoned.
