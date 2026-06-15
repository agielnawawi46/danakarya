<?php

namespace App\Console\Commands;

use App\Services\RolesAndPermissionsService;
use Illuminate\Console\Command;

class SeedRolesAndPermissions extends Command
{
    protected $signature = 'app:seed-roles {--force : Force re-seed even if already seeded}';

    protected $description = 'Seed roles and permissions for the application';

    public function handle(): int
    {
        if (!RolesAndPermissionsService::isSeeded() || $this->option('force')) {
            $this->info('Seeding roles and permissions...');
            RolesAndPermissionsService::seed();
            $this->info('Roles and permissions seeded successfully.');
        } else {
            $this->info('Roles and permissions already seeded.');
        }

        return self::SUCCESS;
    }
}
