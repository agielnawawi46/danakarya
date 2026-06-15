<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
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

    public function up(): void
    {
        foreach ($this->tables as $table) {
            DB::statement("ALTER TABLE `{$table}` MODIFY COLUMN `organization_id` BIGINT UNSIGNED NOT NULL");
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            DB::statement("ALTER TABLE `{$table}` MODIFY COLUMN `organization_id` BIGINT UNSIGNED NULL");
        }
    }
};
