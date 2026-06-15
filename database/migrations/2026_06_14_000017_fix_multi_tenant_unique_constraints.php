<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix shu table: drop year unique and add org+year composite unique
        // Skip if already applied (DDL auto-commit on partial failure)
        if (Schema::hasIndex('shu', 'shu_year_unique')) {
            Schema::table('shu', function (Blueprint $table) {
                $table->dropUnique('shu_year_unique');
            });
        }

        if (! Schema::hasIndex('shu', 'idx_shu_org_year')) {
            Schema::table('shu', function (Blueprint $table) {
                $table->unique(['organization_id', 'year'], 'idx_shu_org_year');
            });
        }

        // Fix savings table: drop user_id+type unique and add org+user_id+type composite unique
        // Need to drop FK first, then re-add after index change
        if (Schema::hasIndex('savings', 'savings_user_id_type_unique')) {
            // Ensure FK index exists on user_id first
            if (! Schema::hasIndex('savings', 'idx_savings_user_id_fk')) {
                Schema::table('savings', function (Blueprint $table) {
                    $table->index('user_id', 'idx_savings_user_id_fk');
                });
            }

            // Drop FK, replace unique index, re-add FK
            Schema::table('savings', function (Blueprint $table) {
                $table->dropForeign('savings_user_id_foreign');
                $table->dropIndex('savings_user_id_type_unique');
                $table->unique(['organization_id', 'user_id', 'type'], 'idx_savings_org_user_type_unique');
            });

            Schema::table('savings', function (Blueprint $table) {
                $table->foreign('user_id', 'savings_user_id_foreign')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // Add indexes on frequently queried columns (skip if already exist)
        Schema::table('savings_transactions', function (Blueprint $table) {
            if (! Schema::hasIndex('savings_transactions', 'idx_st_type')) {
                $table->index('type', 'idx_st_type');
            }
            if (! Schema::hasIndex('savings_transactions', 'idx_st_status')) {
                $table->index('status', 'idx_st_status');
            }
            if (! Schema::hasIndex('savings_transactions', 'idx_st_org_created')) {
                $table->index(['organization_id', 'created_at'], 'idx_st_org_created');
            }
        });

        Schema::table('loans', function (Blueprint $table) {
            if (! Schema::hasIndex('loans', 'idx_loans_status')) {
                $table->index('status', 'idx_loans_status');
            }
        });

        Schema::table('installments', function (Blueprint $table) {
            if (! Schema::hasIndex('installments', 'idx_installments_status')) {
                $table->index('status', 'idx_installments_status');
            }
            if (! Schema::hasIndex('installments', 'idx_installments_paid_date')) {
                $table->index('paid_date', 'idx_installments_paid_date');
            }
            if (! Schema::hasIndex('installments', 'idx_installments_loan_status')) {
                $table->index(['loan_id', 'status'], 'idx_installments_loan_status');
            }
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            if (! Schema::hasIndex('activity_logs', 'idx_activity_logs_org_action')) {
                $table->index(['organization_id', 'action'], 'idx_activity_logs_org_action');
            }
            if (! Schema::hasIndex('activity_logs', 'idx_activity_logs_org_created')) {
                $table->index(['organization_id', 'created_at'], 'idx_activity_logs_org_created');
            }
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            if (! Schema::hasIndex('journal_entries', 'idx_journal_org_ref_type_ref')) {
                $table->index(['organization_id', 'reference_type', 'reference_id'], 'idx_journal_org_ref_type_ref');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shu', function (Blueprint $table) {
            if (Schema::hasIndex('shu', 'idx_shu_org_year')) {
                $table->dropUnique('idx_shu_org_year');
            }
            if (! Schema::hasIndex('shu', 'shu_year_unique')) {
                $table->unique('year');
            }
        });

        Schema::table('savings', function (Blueprint $table) {
            if (Schema::hasIndex('savings', 'idx_savings_org_user_type_unique')) {
                $table->dropForeign('savings_user_id_foreign');
                $table->dropUnique('idx_savings_org_user_type_unique');
                $table->unique(['user_id', 'type']);
                $table->foreign('user_id', 'savings_user_id_foreign')->references('id')->on('users')->onDelete('cascade');
            }
            if (Schema::hasIndex('savings', 'idx_savings_user_id_fk')) {
                $table->dropIndex('idx_savings_user_id_fk');
            }
        });

        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->dropIndex('idx_st_type');
            $table->dropIndex('idx_st_status');
            $table->dropIndex('idx_st_org_created');
        });

        Schema::table('loans', function (Blueprint $table) {
            if (Schema::hasIndex('loans', 'idx_loans_status')) {
                $table->dropIndex('idx_loans_status');
            }
        });

        Schema::table('installments', function (Blueprint $table) {
            $table->dropIndex('idx_installments_status');
            $table->dropIndex('idx_installments_paid_date');
            $table->dropIndex('idx_installments_loan_status');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('idx_activity_logs_org_action');
            $table->dropIndex('idx_activity_logs_org_created');
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropIndex('idx_journal_org_ref_type_ref');
        });
    }
};
