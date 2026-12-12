<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use MrJohnMain\Nina\Library\UpgradeState;
use MrJohnMain\Nina\Library\VersionManager;
use Throwable;

class Upgrade extends Command
{
    protected $signature = 'nina:upgrade
                            {tag? : Upgrade straight to this release}
                            {--pending : Run the upgrade requested through the admin page, if there is one}
                            {--recover : Restore the previous version after an upgrade was interrupted}';

    protected $description = 'Upgrade NINA to a tagged release';

    public function handle(VersionManager $versions, UpgradeState $state): int
    {
        if (! $state->acquireLock()) {
            $this->error('Another NINA upgrade is already running.');

            return self::FAILURE;
        }

        $current = $state->current();

        try {
            if ($this->option('recover')) {
                $this->info($versions->recover());
                $state->update(['status' => UpgradeState::FAILED, 'step' => null, 'message' => 'The interrupted upgrade was undone.']);

                return self::SUCCESS;
            }

            if (($current['status'] ?? null) === UpgradeState::INTERRUPTED) {
                $this->error('An earlier upgrade was interrupted. Run nina:upgrade --recover first.');

                return self::FAILURE;
            }

            $tag = $this->argument('tag');

            if (! $tag) {
                if (! $this->option('pending')) {
                    $this->error('Give a tag to upgrade to, or use --pending or --recover.');

                    return self::FAILURE;
                }

                if (($current['status'] ?? null) !== UpgradeState::QUEUED) {
                    return self::SUCCESS;
                }

                $tag = $current['tag'];
            }

            $state->update(['status' => UpgradeState::RUNNING, 'tag' => $tag, 'step' => 'Starting', 'message' => null]);

            $message = $versions->upgrade($tag, function (string $step) use ($state): void {
                $state->update(['step' => $step]);
                $this->line($step);
            });

            $state->update(['status' => UpgradeState::SUCCEEDED, 'step' => null, 'message' => $message]);
            $this->info($message);

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $state->update(['status' => UpgradeState::FAILED, 'step' => null, 'message' => $exception->getMessage()]);
            $this->error($exception->getMessage());

            return self::FAILURE;
        } finally {
            $state->releaseLock();
        }
    }
}
