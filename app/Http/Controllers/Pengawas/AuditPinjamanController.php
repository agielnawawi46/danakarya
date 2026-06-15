<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\View\View;

class AuditPinjamanController extends Controller
{
    public function index(): View
    {
        $outstanding = Loan::whereIn('status', ['approved', 'ready_for_disbursement', 'active'])->sum('amount');

        $stats = Loan::selectRaw("
            SUM(CASE WHEN status IN ('active', 'paid') THEN 1 ELSE 0 END) as plafon_cair,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as permohonan_baru,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as ditolak,
            SUM(CASE WHEN status IN ('approved', 'ready_for_disbursement') THEN 1 ELSE 0 END) as menunggu_pencairan
        ")->first();

        $statsList = [
            ['name' => 'Plafon Cair', 'count' => $stats->plafon_cair ?? 0],
            ['name' => 'Permohonan Baru', 'count' => $stats->permohonan_baru ?? 0],
            ['name' => 'Ditolak', 'count' => $stats->ditolak ?? 0],
            ['name' => 'Menunggu Pencairan', 'count' => $stats->menunggu_pencairan ?? 0],
        ];

        $auditPinjaman = Loan::with('user')
            ->latest()
            ->paginate(20)
            ->through(fn($loan) => [
                'peminjam' => $loan->user->name,
                'no_berkas' => $loan->loan_number,
                'tujuan' => $loan->purpose ?? '-',
                'nominal' => $loan->amount,
                'status_audit' => match ($loan->status) {
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'ready_for_disbursement' => 'Siap Cair',
                    'active' => 'Aktif',
                    'rejected' => 'Ditolak',
                    'paid' => 'Lunas',
                    default => $loan->status,
                },
            ]);

        return view('pengawas.audpinjaman.index', compact(
            'outstanding', 'statsList', 'auditPinjaman'
        ));
    }
}
