<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillOrganizationId extends Command
{
    protected $signature = 'app:backfill-organization-id {--organization-id=1 : Organization ID to assign}';

    protected $description = 'Backfill organization_id = 1 for all existing records that have null';

    private array $tables = [
        'users',
        'savings',
        'savings_transactions',
        'loans',
        'installments',
        'shu',
        'shu_members',
        'payrolls',
        'activity_logs',
    ];

    public function handle(): int
    {
        $orgId = (int) $this->option('organization-id');

        if (! $this->confirm("This will set organization_id = {$orgId} for all null records in " . count($this->tables) . ' tables. Continue?')) {
            $this->info('Cancelled.');

            return 1;
        }

        $totalUpdated = 0;

        foreach ($this->tables as $table) {
            $affected = DB::table($table)
                ->whereNull('organization_id')
                ->update(['organization_id' => $orgId]);

            if ($affected > 0) {
                $this->info("{$table}: {$affected} rows updated.");
            } else {
                $this->line("{$table}: no null rows.");
            }

            $totalUpdated += $affected;
        }

        $this->newLine();
        $this->info("Backfill complete. Total rows updated: {$totalUpdated}");

        return 0;
    }
}
