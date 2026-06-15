<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Loan;
use App\Models\Saving;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function index(): View
    {
        $recentLogs = ActivityLog::with('user')->latest()->take(10)->get();

        $stats = Cache::remember('monitoring_stats_' . auth()->id(), 60, function () {
            return [
                'totalLogs' => ActivityLog::where('created_at', '>=', now()->subDays(30))->count(),
                'totalUsers' => User::count(),
                'totalLoans' => Loan::count(),
                'totalSavings' => Saving::count(),
                'loginBerhasil' => ActivityLog::where('action', 'login')
                    ->where('created_at', '>=', now()->subDays(30))
                    ->count(),
                'loginGagal' => ActivityLog::where('action', 'login_failed')
                    ->where('created_at', '>=', now()->subDays(30))
                    ->count(),
            ];
        });

        $logsPerDay = ActivityLog::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topActions = ActivityLog::selectRaw('action, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('action')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return view('admin.monitoring.index', compact(
            'recentLogs', 'stats', 'logsPerDay', 'topActions'
        ));
    }
}
