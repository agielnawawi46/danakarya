<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Installment;
use App\Models\Loan;
use App\Models\Organization;
use App\Models\Saving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PinjamanController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $pinjamanAktif = Loan::where('user_id', $user->id)
            ->whereIn('status', ['approved', 'ready_for_disbursement', 'active'])
            ->first();

        $sisaHutang = 0;
        $sisaAngsuran = 0;
        $progressPercent = 0;
        $angsuranBulanIni = 0;
        $jatuhTempo = null;
        $pokok = 0;
        $jasa = 0;
        $estimasiBulanan = 0;

        if ($pinjamanAktif) {
            $totals = Installment::where('loan_id', $pinjamanAktif->id)
                ->selectRaw("
                    COUNT(*) as total,
                    SUM(CASE WHEN status='paid' THEN 1 ELSE 0 END) as terbayar,
                    SUM(CASE WHEN status='pending' THEN amount ELSE 0 END) as sisa_hutang
                ")
                ->first();

            $terbayar = $totals->terbayar ?? 0;
            $totalAngsuran = $totals->total ?? 0;
            $sisaAngsuran = $totalAngsuran - $terbayar;
            $sisaHutang = $totals->sisa_hutang ?? 0;
            $progressPercent = $totalAngsuran > 0 ? round(($terbayar / $totalAngsuran) * 100) : 0;

            $angsuranBerikutnya = Installment::where('loan_id', $pinjamanAktif->id)
                ->where('status', 'pending')
                ->orderBy('installment_number')
                ->first();

            if ($angsuranBerikutnya) {
                $angsuranBulanIni = $angsuranBerikutnya->amount;
                $jatuhTempo = $angsuranBerikutnya->due_date;
                $pokok = $angsuranBerikutnya->principal;
                $jasa = $angsuranBerikutnya->interest;
            }

            $estimasiBulanan = $pinjamanAktif->monthly_payment;
        }

        $riwayatPinjaman = Loan::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('anggota.pinjaman.index', compact(
            'sisaHutang', 'sisaAngsuran', 'progressPercent',
            'angsuranBulanIni', 'jatuhTempo', 'pokok', 'jasa',
            'estimasiBulanan', 'pinjamanAktif', 'riwayatPinjaman'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100000',
            'purpose' => 'required|string|max:500',
            'tenure_months' => 'required|integer|min:3|max:60',
            'payment_method' => 'nullable|string|in:transfer_bank,bayar_langsung',
        ]);

        $user = Auth::user();
        $organization = auth()->user()->organization;
        $bungaRate = $organization?->bunga_rate ?? 0.8;

        $activeLoan = Loan::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'ready_for_disbursement', 'active'])
            ->exists();
        if ($activeLoan) {
            return back()->with('error', 'Anda masih memiliki pinjaman yang belum diselesaikan.')->withInput();
        }

        if ($organization->require_active_member && $user->status !== 'active') {
            return back()->with('error', 'Hanya anggota aktif yang dapat mengajukan pinjaman.')->withInput();
        }

        $memberSavings = Saving::where('user_id', $user->id)->sum('balance');
        $maxLoanBySavings = $memberSavings * ($organization->max_loan_percentage / 100);
        $maxLoanAmount = $organization->max_loan_amount > 0
            ? min($maxLoanBySavings, $organization->max_loan_amount)
            : $maxLoanBySavings;
        if ($request->amount > $maxLoanAmount) {
            $formatted = 'Rp ' . number_format($maxLoanAmount, 0, ',', '.');
            return back()->with('error', "Jumlah pinjaman melebihi batas maksimum ({$formatted}).")->withInput();
        }

        if ($request->tenure_months > $organization->max_tenor) {
            return back()->with('error', 'Tenor pinjaman melebihi batas maksimum ' . $organization->max_tenor . ' bulan.')->withInput();
        }

        $totalBunga = $request->amount * ($bungaRate / 100) * $request->tenure_months;
        $totalPayment = $request->amount + $totalBunga;
        $monthlyPayment = $totalPayment / $request->tenure_months;

        $maxInstallment = $user->base_salary * ($organization->max_salary_deduction / 100);
        if ($monthlyPayment > $maxInstallment) {
            $formatted = 'Rp ' . number_format($maxInstallment, 0, ',', '.');
            return back()->with('error', "Cicilan bulanan melebihi batas potongan gaji ({$formatted}).")->withInput();
        }

        $loan = Loan::create([
            'loan_number' => 'PJM-' . now()->format('Ymd') . '-' . str_pad((string) (Loan::max('id') + 1), 4, '0', STR_PAD_LEFT),
            'user_id' => $user->id,
            'amount' => $request->amount,
            'interest_rate' => $bungaRate,
            'tenure_months' => $request->tenure_months,
            'monthly_payment' => round($monthlyPayment, 2),
            'total_interest' => $totalBunga,
            'total_payment' => $totalPayment,
            'purpose' => $request->purpose,
            'payment_method' => $request->payment_method ?? 'transfer_bank',
            'status' => 'pending',
        ]);

        return redirect()->route('anggota.pinjaman')->with('success', 'Pengajuan pinjaman berhasil dikirim!');
    }
}
