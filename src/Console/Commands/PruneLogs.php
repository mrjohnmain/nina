<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PruneLogs extends Command
{
    private const LOG_TABLES = ['log_access', 'log_activity', 'log_categories', 'log_urls', 'log_views', 'log_commands', 'log_widgets'];

    private const USAGE_MONTHS = 2;

    protected $signature = 'nina:prune-logs {--days= : Keep this many days, instead of nina.log.retention-days}';

    protected $description = 'Delete log rows older than the retention period';

    public function handle(): int
    {
        // Allowances only look at the current month, so this needs no setting
        if (Schema::hasTable('usage_events')) {
            DB::table('usage_events')->where('created_at', '<', now()->subMonths(self::USAGE_MONTHS))->delete();
        }

        // These have a period of their own, as the dashboard compares years
        if (Schema::hasTable('log_visits') && ($visits = config('nina.visits.retention-days')) !== null) {
            $this->line('log_visits: '.DB::table('log_visits')->where('created_at', '<', now()->subDays((int) $visits))->delete());
        }

        $days = $this->option('days') ?? config('nina.log.retention-days');

        if ($days === null) {
            $this->info('No retention period is set, so nothing was deleted.');

            return self::SUCCESS;
        }

        foreach (array_merge(self::LOG_TABLES, config('nina.log.tables', [])) as $table) {
            if (Schema::hasTable($table)) {
                $this->line($table.': '.DB::table($table)->where('created_at', '<', now()->subDays((int) $days))->delete());
            }
        }


        return self::SUCCESS;
    }
}
