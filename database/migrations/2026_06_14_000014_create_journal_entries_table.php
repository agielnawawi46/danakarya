<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations');
            $table->string('journal_no');
            $table->date('date');
            $table->text('description');
            $table->foreignId('coa_id')->constrained('coa');
            $table->enum('type', ['debit', 'kredit']);
            $table->decimal('amount', 15, 2);
            $table->string('reference_type')->nullable(); // loan, savings, payroll, etc.
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            $table->index(['organization_id', 'date']);
            $table->index(['organization_id', 'coa_id']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_entries');
    }
};