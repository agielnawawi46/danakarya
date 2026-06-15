<?php

namespace App\Services;

use App\Models\Coa;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    public function createCoa(array $data): Coa
    {
        return Coa::create([
            'organization_id' => auth()->user()->organization_id,
            'code' => $data['code'],
            'name' => $data['name'],
            'type' => $data['type'],
            'normal_balance' => $data['normal_balance'],
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);
    }

    public function updateCoa(Coa $coa, array $data): Coa
    {
        $coa->update($data);
        return $coa->fresh();
    }

    public function deleteCoa(Coa $coa): void
    {
        if ($coa->journalEntries()->exists()) {
            throw new \InvalidArgumentException('Akun ini sudah memiliki jurnal, tidak bisa dihapus.');
        }
        $coa->delete();
    }

    public function createJournal(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $user = auth()->user();
            $orgId = $user->organization_id;
            $journalNo = $this->generateJournalNo($orgId);
            $entries = [];

            foreach ($data['entries'] as $entry) {
                $entries[] = JournalEntry::create([
                    'organization_id' => $orgId,
                    'journal_no' => $journalNo,
                    'date' => $data['date'],
                    'description' => $data['description'],
                    'coa_id' => $entry['coa_id'],
                    'type' => $entry['type'],
                    'amount' => $entry['amount'],
                    'reference_type' => $data['reference_type'] ?? null,
                    'reference_id' => $data['reference_id'] ?? null,
                    'created_by' => $user->id,
                ]);
            }

            return $entries;
        });
    }

    public function generateJournalNo(int $orgId): string
    {
        $prefix = 'JURNAL-' . date('Ymd') . '-';
        $last = JournalEntry::where('organization_id', $orgId)
            ->where('journal_no', 'like', $prefix . '%')
            ->orderBy('journal_no', 'desc')
            ->lockForUpdate()
            ->first();

        $num = $last ? (int) substr($last->journal_no, -4) + 1 : 1;

        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function getBukuBesar(int $orgId, ?int $coaId = null, ?string $startDate = null, ?string $endDate = null)
    {
        $baseQuery = JournalEntry::where('organization_id', $orgId)
            ->orderBy('date')
            ->orderBy('id');

        if ($startDate) {
            $baseQuery->where('date', '>=', $startDate);
        }

        if ($endDate) {
            $baseQuery->where('date', '<=', $endDate);
        }

        $coaIds = $coaId
            ? collect([$coaId])
            : $baseQuery->clone()->distinct()->pluck('coa_id');

        $result = [];
        foreach ($coaIds as $cid) {
            $items = $baseQuery->clone()
                ->where('coa_id', $cid)
                ->with('coa')
                ->get();

            if ($items->isEmpty()) continue;

            $coa = $items->first()->coa;
            $saldo = 0;
            $rows = [];

            foreach ($items as $item) {
                if ($item->type === 'debit') {
                    $saldo += $item->amount;
                } else {
                    $saldo -= $item->amount;
                }

                $displaySaldo = $coa->normal_balance === 'kredit' ? -$saldo : $saldo;

                $rows[] = [
                    'date' => $item->date,
                    'description' => $item->description,
                    'debit' => $item->type === 'debit' ? $item->amount : 0,
                    'kredit' => $item->type === 'kredit' ? $item->amount : 0,
                    'saldo' => $displaySaldo,
                ];
            }

            $result[] = [
                'coa' => $coa,
                'rows' => $rows,
                'saldo_akhir' => $displaySaldo,
            ];
        }

        return $result;
    }

    public function getNeracaSaldo(int $orgId, ?string $date = null)
    {
        $query = JournalEntry::where('organization_id', $orgId)
            ->selectRaw('coa_id,
                SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit,
                SUM(CASE WHEN type = "kredit" THEN amount ELSE 0 END) as total_kredit')
            ->with('coa')
            ->groupBy('coa_id');

        if ($date) {
            $query->where('date', '<=', $date);
        }

        $entries = $query->get();

        $result = [];
        foreach ($entries as $entry) {
            $coa = $entry->coa;
            $debit = (float) $entry->total_debit;
            $kredit = (float) $entry->total_kredit;

            $saldo = $coa->normal_balance === 'debit'
                ? $debit - $kredit
                : $kredit - $debit;

            $result[] = [
                'coa' => $coa,
                'debit' => $debit,
                'kredit' => $kredit,
                'saldo' => $saldo,
            ];
        }

        return $result;
    }

    public function getLabaRugi(int $orgId, ?string $startDate = null, ?string $endDate = null)
    {
        $pendapatan = $this->getSaldoByType($orgId, 'pendapatan', $startDate, $endDate);
        $biaya = $this->getSaldoByType($orgId, 'biaya', $startDate, $endDate);

        $totalPendapatan = collect($pendapatan)->sum('saldo');
        $totalBiaya = collect($biaya)->sum('saldo');
        $labaBersih = $totalPendapatan - $totalBiaya;

        return [
            'pendapatan' => $pendapatan,
            'biaya' => $biaya,
            'total_pendapatan' => $totalPendapatan,
            'total_biaya' => $totalBiaya,
            'laba_bersih' => $labaBersih,
        ];
    }

    private function getSaldoByType(int $orgId, string $type, ?string $startDate, ?string $endDate)
    {
        $query = JournalEntry::where('organization_id', $orgId)
            ->selectRaw('coa_id,
                SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit,
                SUM(CASE WHEN type = "kredit" THEN amount ELSE 0 END) as total_kredit')
            ->whereHas('coa', fn($q) => $q->where('type', $type))
            ->with('coa')
            ->groupBy('coa_id');

        if ($startDate) {
            $query->where('date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('date', '<=', $endDate);
        }

        $entries = $query->get();

        $result = [];
        foreach ($entries as $entry) {
            $coa = $entry->coa;
            $debit = (float) $entry->total_debit;
            $kredit = (float) $entry->total_kredit;

            $saldo = $coa->normal_balance === 'debit'
                ? $debit - $kredit
                : $kredit - $debit;

            $result[] = [
                'coa' => $coa,
                'saldo' => $saldo,
            ];
        }

        return $result;
    }
}
