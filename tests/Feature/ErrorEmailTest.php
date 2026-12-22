<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Mail;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use RuntimeException;

class ErrorEmailTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['nina.errors.email' => true, 'nina.errors.to' => 'admin@example.invalid', 'nina.errors.cache' => 'array', 'mail.default' => 'array']);
    }

    private function sent(): array
    {
        return Mail::mailer('array')->getSymfonyTransport()->messages()->map(fn ($sent) => $sent->getOriginalMessage())->all();
    }

    /** Thrown from one line, so that only the message differs */
    private function fail_with(string $message): void
    {
        report(new RuntimeException($message));
    }

    public function test_an_exception_is_emailed_with_its_message(): void
    {
        $this->fail_with('The thread snapped');

        $this->assertCount(1, $this->sent());
        $this->assertSame('admin@example.invalid', $this->sent()[0]->getTo()[0]->getAddress());
        $this->assertStringContainsString('The thread snapped', $this->sent()[0]->getTextBody());
    }

    public function test_the_same_issue_is_emailed_once_until_the_window_passes(): void
    {
        $this->fail_with('Design 1 failed');
        $this->fail_with('Design 2 failed');
        $this->assertCount(1, $this->sent());

        $this->travel(config('nina.errors.repeat-minutes') + 1)->minutes();
        $this->fail_with('Design 3 failed');

        $this->assertCount(2, $this->sent());
        $this->assertStringContainsString('Happened 1 more times', $this->sent()[1]->getTextBody());
    }

    public function test_different_issues_are_capped_each_hour(): void
    {
        config(['nina.errors.max-per-hour' => 2]);

        foreach (['one', 'two', 'three'] as $message) {
            $this->fail_with($message);
        }

        $this->assertCount(2, $this->sent());

        $this->travel(61)->minutes();
        $this->fail_with('three');

        $this->assertCount(3, $this->sent());
    }

    public function test_query_values_are_left_out(): void
    {
        report(new QueryException('sqlite', 'select * from x where email = ?', ['secret@example.invalid'], new \PDOException('no such table: x')));

        $this->assertStringNotContainsString('secret@', $this->sent()[0]->getSubject().$this->sent()[0]->getTextBody());
    }

    public function test_nothing_is_sent_without_an_address_or_when_off(): void
    {
        config(['nina.errors.to' => null]);
        $this->fail_with('one');
        config(['nina.errors.to' => 'admin@example.invalid', 'nina.errors.email' => false]);
        $this->fail_with('two');

        $this->assertCount(0, $this->sent());
    }

    public function test_repeats_are_held_back_without_a_named_cache(): void
    {
        config(['nina.errors.cache' => null]);
        \Illuminate\Support\Facades\File::deleteDirectory(storage_path('framework/cache/nina-errors-'.posix_geteuid()));
        \Illuminate\Support\Facades\File::ensureDirectoryExists(storage_path('framework/cache'));

        $this->fail_with('Design 1 failed');
        $this->fail_with('Design 2 failed');

        $this->assertCount(1, $this->sent());
    }

    public function test_the_doctor_says_when_nobody_would_be_told(): void
    {
        config(['nina.errors.to' => null]);
        $this->app->detectEnvironment(fn () => 'production');

        $this->artisan('nina:doctor')->expectsOutputToContain('Nobody is emailed about errors.');
    }

    public function test_a_mail_failure_does_not_become_another_error(): void
    {
        Mail::shouldReceive('raw')->once()->andThrow(new RuntimeException('Mail is down'));

        $this->fail_with('one');

        $this->addToAssertionCount(1);
    }
}
