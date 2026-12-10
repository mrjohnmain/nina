<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use MrJohnMain\Nina\Jobs\RunBackgroundTask;
use MrJohnMain\Nina\Library\BackgroundTask;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class SampleHandler
{
    public static ?int $ran_as = null;

    public function handle(BackgroundTask $task, $user): array
    {
        self::$ran_as = Auth::id();

        if ($task->get('options')['explode'] ?? false) {
            throw new \RuntimeException('Failed');
        }

        return ['redirect' => '/done', 'message' => 'Done'];
    }
}

class BackgroundTaskTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['nina.tasks.handlers.sample' => SampleHandler::class]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(BackgroundTask::root());

        parent::tearDown();
    }

    public function test_it_runs_as_the_person_who_asked(): void
    {
        $user = $this->user();
        $task = BackgroundTask::create('sample', $user->id);

        (new RunBackgroundTask($task))->handle();

        $this->assertSame($user->id, SampleHandler::$ran_as);
    }

    public function test_a_worker_forgets_who_it_ran_as(): void
    {
        $task = BackgroundTask::create('sample', $this->user()->id);

        (new RunBackgroundTask($task))->handle();

        $this->assertNull(Auth::user());
    }

    public function test_a_failing_handler_is_recorded(): void
    {
        $task = BackgroundTask::create('sample', $this->user()->id, ['explode' => true]);

        (new RunBackgroundTask($task))->handle();

        $this->assertSame(BackgroundTask::FAILED, BackgroundTask::find($task->id)->get('status'));
    }

    public function test_a_killed_job_stops_the_page_waiting(): void
    {
        $task = BackgroundTask::create('sample', $this->user()->id);

        (new RunBackgroundTask($task))->failed();

        $this->assertTrue(BackgroundTask::find($task->id)->isFinished());
    }

    public function test_someone_elses_task_is_hidden(): void
    {
        $task = BackgroundTask::create('sample', $this->user()->id);

        $this->actingAs($this->user())->getJson('/task/'.$task->id)->assertNotFound();
    }

    public function test_a_task_id_cannot_reach_other_files(): void
    {
        $this->assertNull(BackgroundTask::find('../../etc'));
    }

    public function test_its_owner_can_check_on_it(): void
    {
        $user = $this->user();
        $task = BackgroundTask::create('sample', $user->id);

        $this->actingAs($user)->getJson('/task/'.$task->id)->assertJsonPath('finished', false);
    }

    public function test_a_result_is_not_available_early(): void
    {
        $user = $this->user();
        $task = BackgroundTask::create('sample', $user->id);

        $this->actingAs($user)->get('/task/'.$task->id.'/result')->assertStatus(409);
    }

    public function test_a_finished_result_is_delivered_once(): void
    {
        $user = $this->user();
        $task = BackgroundTask::create('sample', $user->id);
        (new RunBackgroundTask($task))->handle();

        $this->actingAs($user)->get('/task/'.$task->id.'/result')->assertRedirect('/done');

        $this->assertNull(BackgroundTask::find($task->id));
    }

    public function test_old_tasks_are_pruned(): void
    {
        $task = BackgroundTask::create('sample', $this->user()->id);
        touch($task->directory(), now()->subHours(2)->timestamp);

        $this->artisan('nina:prune-tasks')->assertExitCode(0);

        $this->assertNull(BackgroundTask::find($task->id));
    }
}
