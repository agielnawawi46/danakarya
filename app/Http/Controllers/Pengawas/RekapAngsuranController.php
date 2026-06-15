<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\Installment;
use App\Models\Loan;
use Illuminate\View\View;

class RekapAngsuranController extends Controller
{
    public function index(): View
    {
        $lancarCount = Installment::where('status', 'paid')->count();
        $menunggakCount = Installment::where('status', 'pending')
            ->where('due_date', '<', now())
            ->count();
        $totalAktif = Installment::count();

        $loans = Loan::with('user')
            ->whereIn('status', ['active', 'approved', 'ready_for_disbursement', 'paid'])
            ->orderBy('created_at', 'desc')
            ->get();

        $daftarAngsuran = $loans->flatMap(function ($loan) {
            $installments = $loan->installments()->select('status', 'due_date', 'amount', 'installment_number', 'loan_id')->get();
            $pendingAmount = $installments->where('status', 'pending')->sum('amount');

            return $installments->map(function ($inst) use ($loan, $pendingAmount) {
                $isOverdue = $inst->status === 'pending' && $inst->due_date < now();

                return [
                    'nama_anggota' => $loan->user?->name ?? '-',
                    'no_pinjaman' => $loan->loan_number,
                    'angsuran_ke' => $inst->installment_number . '/' . $loan->tenure_months,
                    'total_angsuran' => $inst->amount,
                    'sisa_outstanding' => $pendingAmount,
                    'status_label' => $isOverdue ? 'menunggak' : ($inst->status === 'paid' ? 'lancar' : 'pending'),
                ];
            });
        })
            ->sortByDesc(fn($item) => $item['status_label'] === 'menunggak' ? 0 : 1)
            ->values();

        return view('pengawas.rekapangsuran.index', compact(
            'lancarCount', 'menunggakCount', 'totalAktif', 'daftarAngsuran'
        ));
    }
}
