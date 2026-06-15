<?php

namespace App\Console\Commands;

use App\Models\Organization;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\Console\Command;

class ProcessPayroll extends Command
{
    protected $signature = 'app:process-payroll {organization_id? : ID organisasi (kosong untuk semua)}';

    protected $description = 'Proses payroll semua anggota aktif secara otomatis';

    public function handle(): int
    {
        $orgId = $this->argument('organization_id');

        $organizations = $orgId
            ? Organization::where('id', $orgId)->get()
            : Organization::where('payroll_enabled', true)->get();

        if ($organizations->isEmpty()) {
            $this->warn('Tidak ada organisasi dengan payroll aktif.');
            return Command::SUCCESS;
        }

        $periodMonth = now()->month;
        $periodYear = now()->year;
        $totalProcessed = 0;

        foreach ($organizations as $org) {
            $this->info("Memproses organisasi: {$org->name}");

            $members = User::where('organization_id', $org->id)
                ->where('status', 'active')
                ->role('anggota')
                ->get();

            foreach ($members as $member) {
                $exists = Payroll::where('organization_id', $org->id)
                    ->where('user_id', $member->id)
                    ->where('period_month', $periodMonth)
                    ->where('period_year', $periodYear)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $baseSalary = $member->base_salary ?? 3500000;
                $wajibDeduction = $org->wajib_amount ?? 50000;

                Payroll::create([
                    'organization_id' => $org->id,
                    'user_id' => $member->id,
                    'period_month' => $periodMonth,
                    'period_year' => $periodYear,
                    'base_salary' => $baseSalary,
                    'allowance' => 0,
                    'wajib_deduction' => $wajibDeduction,
                    'other_deduction' => 0,
                    'net_salary' => max(0, $baseSalary - $wajibDeduction),
                    'status' => 'processed',
                    'processed_at' => now(),
                ]);

                $totalProcessed++;
                $this->line("  ✓ {$member->name}");
            }
        }

        $this->info("Selesai! {$totalProcessed} payroll berhasil diproses.");
        return Command::SUCCESS;
    }
}
