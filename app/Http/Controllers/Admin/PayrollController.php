<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(): View
    {
        $org = auth()->user()->organization;

        $payrolls = Payroll::with('user')
            ->orderBy('period_year', 'desc')
            ->orderBy('period_month', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $totalPengeluaran = Payroll::where('status', 'paid')->sum('net_salary');
        $totalPotongan = Payroll::where('status', 'paid')->sum('wajib_deduction');
        $totalProcessed = Payroll::where('status', 'processed')->sum('net_salary');
        $totalPending = Payroll::where('status', 'pending')->count();

        $anggota = User::where('organization_id', $org->id)
            ->where('status', 'active')
            ->role('anggota')
            ->get(['id', 'name', 'base_salary']);

        $currentMonth = now()->month;
        $currentYear = now()->year;

        $sudahDiproses = Payroll::where('organization_id', $org->id)
            ->where('period_month', $currentMonth)
            ->where('period_year', $currentYear)
            ->exists();

        $previewAnggota = $anggota->map(function ($user) use ($org, $currentMonth, $currentYear) {
            $alreadyProcessed = Payroll::where('organization_id', $org->id)
                ->where('user_id', $user->id)
                ->where('period_month', $currentMonth)
                ->where('period_year', $currentYear)
                ->exists();

            $baseSalary = $user->base_salary ?? 3500000;
            $wajibDeduction = $org->wajib_amount ?? 50000;

            return [
                'id' => $user->id,
                'name' => $user->name,
                'base_salary' => $baseSalary,
                'wajib_deduction' => $wajibDeduction,
                'net_salary' => max(0, $baseSalary - $wajibDeduction),
                'already_processed' => $alreadyProcessed,
            ];
        })->toArray();

        return view('admin.penggajian.index', compact(
            'payrolls',
            'totalPengeluaran',
            'totalPotongan',
            'totalProcessed',
            'totalPending',
            'previewAnggota',
            'sudahDiproses',
            'org',
        ));
    }

    public function batchProcess(Request $request): RedirectResponse
    {
        $org = $request->user()->organization;
        $periodMonth = now()->month;
        $periodYear = now()->year;
        $count = 0;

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

            $count++;
        }

        ActivityLog::create([
            'organization_id' => $org->id,
            'user_id' => $request->user()->id,
            'action' => 'batch_process_payroll',
            'description' => "Batch proses payroll {$count} anggota periode {$periodMonth}/{$periodYear}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.penggajian')
            ->with('success', "Payroll berhasil diproses untuk {$count} anggota.");
    }
}
