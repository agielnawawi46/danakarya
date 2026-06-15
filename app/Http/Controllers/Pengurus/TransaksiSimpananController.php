<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Organization;
use App\Models\Saving;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiSimpananController extends Controller
{
    public function index(): View
    {
        $totals = Saving::selectRaw("
            SUM(CASE WHEN type='pokok' THEN balance ELSE 0 END) as total_pokok,
            SUM(CASE WHEN type='wajib' THEN balance ELSE 0 END) as total_wajib,
            SUM(CASE WHEN type='sukarela' THEN balance ELSE 0 END) as total_sukarela
        ")->first();

        $totalPokok = $totals->total_pokok ?? 0;
        $totalWajib = $totals->total_wajib ?? 0;
        $totalSukarela = $totals->total_sukarela ?? 0;

        $transaksi = SavingsTransaction::with(['savingAccount.user', 'user', 'verifier'])
            ->latest()
            ->take(50)
            ->get();

        $organization = auth()->user()->organization;

        $anggota = User::role('anggota')->select('id', 'name', 'member_code')->orderBy('name')->get();

        return view('pengurus.transsimpanan.index', compact(
            'totalPokok', 'totalWajib', 'totalSukarela',
            'transaksi', 'organization', 'anggota'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:pokok,wajib,sukarela',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'payment_method' => 'nullable|string|in:transfer_bank,bayar_langsung,potong_gaji',
        ]);

        $orgId = $request->user()->organization_id;

        $saving = Saving::firstOrCreate(
            ['user_id' => $request->user_id, 'type' => $request->type, 'organization_id' => $orgId],
            ['balance' => 0, 'organization_id' => $orgId]
        );

        $saving->increment('balance', $request->amount);

        SavingsTransaction::create([
            'organization_id' => $orgId,
            'saving_id' => $saving->id,
            'user_id' => $request->user_id,
            'type' => 'credit',
            'amount' => $request->amount,
            'status' => 'approved',
            'payment_method' => $request->payment_method ?? 'bayar_langsung',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'description' => $request->description ?? 'Setoran ' . $request->type . ' oleh pengurus',
        ]);

        ActivityLog::create([
            'organization_id' => $orgId,
            'user_id' => $request->user()->id,
            'action' => 'savings_transaction',
            'description' => 'Setoran simpanan ' . $request->type . ' untuk ' . User::find($request->user_id)?->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('pengurus.transsimpanan')->with('success', 'Transaksi simpanan berhasil!');
    }

    public function approve(SavingsTransaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending') {
            return redirect()->route('pengurus.transsimpanan')->with('error', 'Transaksi sudah diproses.');
        }

        $transaction->update([
            'status' => 'approved',
            'verified_by' => request()->user()->id,
            'verified_at' => now(),
        ]);

        $transaction->savingAccount?->increment('balance', $transaction->amount);

        ActivityLog::create([
            'organization_id' => request()->user()->organization_id,
            'user_id' => request()->user()->id,
            'action' => 'savings_approved',
            'description' => 'Menyetujui setoran simpanan #' . $transaction->id . ' untuk ' . ($transaction->user->name ?? 'Unknown'),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('pengurus.transsimpanan')->with('success', 'Transaksi simpanan disetujui!');
    }

    public function reject(SavingsTransaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending') {
            return redirect()->route('pengurus.transsimpanan')->with('error', 'Transaksi sudah diproses.');
        }

        $transaction->update(['status' => 'rejected']);

        ActivityLog::create([
            'organization_id' => request()->user()->organization_id,
            'user_id' => request()->user()->id,
            'action' => 'savings_rejected',
            'description' => 'Menolak setoran simpanan #' . $transaction->id . ' untuk ' . ($transaction->user->name ?? 'Unknown'),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('pengurus.transsimpanan')->with('success', 'Transaksi simpanan ditolak.');
    }
}
