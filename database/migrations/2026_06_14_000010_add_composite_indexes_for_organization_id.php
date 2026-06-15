<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('savings', function (Blueprint $table) {
            $table->index(['organization_id', 'user_id', 'type'], 'idx_savings_org_user_type');
        });

        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->index(['organization_id', 'user_id', 'status'], 'idx_st_org_user_status');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->index(['organization_id', 'user_id', 'status'], 'idx_loans_org_user_status');
        });

        Schema::table('installments', function (Blueprint $table) {
            $table->index(['organization_id', 'loan_id', 'status'], 'idx_installments_org_loan_status');
        });

        Schema::table('shu', function (Blueprint $table) {
            $table->index(['organization_id', 'year', 'status'], 'idx_shu_org_year_status');
        });

        Schema::table('shu_members', function (Blueprint $table) {
            $table->index(['organization_id', 'shu_id', 'user_id'], 'idx_shu_members_org_shu_user');
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->index(['organization_id', 'user_id', 'period_year', 'period_month'], 'idx_payrolls_org_user_period');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index(['organization_id', 'user_id', 'action'], 'idx_activity_logs_org_user_action');
        });
    }

    public function down(): void
    {
        Schema::table('savings', function (Blueprint $table) {
            $table->dropIndex('idx_savings_org_user_type');
        });

        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->dropIndex('idx_st_org_user_status');
        });

        Schema::table('loans', function (Blueprint $table) {
            $table->dropIndex('idx_loans_org_user_status');
        });

        Schema::table('installments', function (Blueprint $table) {
            $table->dropIndex('idx_installments_org_loan_status');
        });

        Schema::table('shu', function (Blueprint $table) {
            $table->dropIndex('idx_shu_org_year_status');
        });

        Schema::table('shu_members', function (Blueprint $table) {
            $table->dropIndex('idx_shu_members_org_shu_user');
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropIndex('idx_payrolls_org_user_period');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('idx_activity_logs_org_user_action');
        });
    }
};
