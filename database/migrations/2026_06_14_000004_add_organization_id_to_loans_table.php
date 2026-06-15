<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->foreignId('organization_id')
                ->nullable()
                ->after('id')
                ->index('idx_loans_organization_id');

            $table->foreign('organization_id', 'fk_loans_organization_id')
                ->references('id')
                ->on('organizations');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropForeign('fk_loans_organization_id');
            $table->dropColumn('organization_id');
        });
    }
};
