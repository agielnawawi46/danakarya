<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalAnggota = User::role('anggota')->count();
        $anggotaAktif = User::role('anggota')->where('status', 'active')->count();
        $anggotaNonaktif = User::role('anggota')->where(function ($q) {
            $q->where('status', '!=', 'active')->orWhereNull('status');
        })->count();
        $newAnggotaThisMonth = User::role('anggota')
            ->where('join_date', '>=', now()->startOfMonth())
            ->count();

        $currentMonth = now()->month;
        $currentYear = now()->year;
        $payrollBulanIni = Payroll::where('period_month', $currentMonth)
            ->where('period_year', $currentYear)
            ->get();
        $payrollSudahDiproses = $payrollBulanIni->isNotEmpty();
        $totalGaji = $payrollBulanIni->sum('net_salary');
        $jumlahAnggotaDiproses = $payrollBulanIni->unique('user_id')->count();

        $organization = auth()->user()->organization;

        $recentAnggota = User::role('anggota')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'totalAnggota', 'anggotaAktif', 'anggotaNonaktif', 'newAnggotaThisMonth',
            'payrollSudahDiproses', 'totalGaji', 'jumlahAnggotaDiproses',
            'organization', 'recentAnggota'
        ));
    }
}
