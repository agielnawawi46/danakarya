<?php

namespace App\Http\Controllers\Pengawas;

use App\Http\Controllers\Controller;
use App\Models\Saving;
use App\Models\SavingsTransaction;
use Illuminate\View\View;

class AuditSimpananController extends Controller
{
    public function index(): View
    {
        $kategoriSimpanan = Saving::selectRaw("SUM(CASE WHEN type='pokok' THEN balance ELSE 0 END) as pokok, SUM(CASE WHEN type='wajib' THEN balance ELSE 0 END) as wajib, SUM(CASE WHEN type='sukarela' THEN balance ELSE 0 END) as sukarela, SUM(balance) as total")
            ->first();

        $totalKasSimpanan = $kategoriSimpanan->total ?? 0;

        $kategoriList = [
            ['name' => 'Simpanan Pokok', 'total' => $kategoriSimpanan->pokok ?? 0],
            ['name' => 'Simpanan Wajib', 'total' => $kategoriSimpanan->wajib ?? 0],
            ['name' => 'Simpanan Sukarela', 'total' => $kategoriSimpanan->sukarela ?? 0],
        ];

        $logMutasi = SavingsTransaction::with('savingAccount.user')
            ->latest()
            ->take(50)
            ->get()
            ->map(fn($trx) => [
                'anggota' => $trx->user->name ?? $trx->savingAccount?->user?->name ?? '-',
                'jenis' => $trx->savingAccount?->type ?? '-',
                'nominal' => $trx->amount,
                'audit_status' => 'Terverifikasi',
            ]);

        return view('pengawas.audsimpanan.index', compact(
            'totalKasSimpanan', 'kategoriList', 'logMutasi'
        ));
    }
}
