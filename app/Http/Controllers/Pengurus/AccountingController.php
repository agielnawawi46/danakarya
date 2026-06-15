<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Coa;
use App\Models\JournalEntry;
use App\Services\AccountingService;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function coa(): View
    {
        $coaList = Coa::withCount('journalEntries')
            ->orderBy('code')
            ->get()
            ->groupBy('type');

        $types = Coa::types();
        $normalBalances = Coa::normalBalances();

        return view('pengurus.akuntansi.coa', compact('coaList', 'types', 'normalBalances'));
    }

    public function storeCoa(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:coa,code,NULL,id,organization_id,' . auth()->user()->organization_id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:aset,kewajiban,modal,pendapatan,biaya',
            'normal_balance' => 'required|in:debit,kredit',
            'description' => 'nullable|string|max:500',
        ]);

        $service = app(AccountingService::class);
        $service->createCoa($request->all());

        return redirect()->route('pengurus.akuntansi.coa')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function updateCoa(Request $request, Coa $coa): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:coa,code,' . $coa->id . ',id,organization_id,' . auth()->user()->organization_id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:aset,kewajiban,modal,pendapatan,biaya',
            'normal_balance' => 'required|in:debit,kredit',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $service = app(AccountingService::class);
        $service->updateCoa($coa, $request->all());

        return redirect()->route('pengurus.akuntansi.coa')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroyCoa(Coa $coa): RedirectResponse
    {
        try {
            $service = app(AccountingService::class);
            $service->deleteCoa($coa);

            return redirect()->route('pengurus.akuntansi.coa')
                ->with('success', 'Akun berhasil dihapus.');
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('pengurus.akuntansi.coa')
                ->with('error', $e->getMessage());
        }
    }

    public function jurnal(): View
    {
        $coaList = Coa::active()->orderBy('code')->get();
        $entries = JournalEntry::with(['coa', 'creator'])
            ->whereDate('date', now())
            ->latest()
            ->paginate(50);

        $totals = JournalEntry::whereDate('date', now())
            ->selectRaw("SUM(CASE WHEN type='debit' THEN amount ELSE 0 END) as total_debit, SUM(CASE WHEN type='kredit' THEN amount ELSE 0 END) as total_kredit")
            ->first();

        $totalDebit = $totals->total_debit ?? 0;
        $totalKredit = $totals->total_kredit ?? 0;

        return view('pengurus.akuntansi.jurnal', compact('coaList', 'entries', 'totalDebit', 'totalKredit'));
    }

    public function storeJurnal(Request $request): RedirectResponse
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:500',
            'entries' => 'required|array|min:2',
            'entries.*.coa_id' => 'required|exists:coa,id',
            'entries.*.type' => 'required|in:debit,kredit',
            'entries.*.amount' => 'required|numeric|min:0',
        ]);

        $totalDebit = collect($request->entries)->where('type', 'debit')->sum('amount');
        $totalKredit = collect($request->entries)->where('type', 'kredit')->sum('amount');

        if (abs($totalDebit - $totalKredit) > 0.01) {
            return redirect()->route('pengurus.akuntansi.jurnal')
                ->with('error', 'Total debit dan kredit harus sama.');
        }

        $service = app(AccountingService::class);
        $service->createJournal($request->all());

        ActivityLogService::log('journal-created', 'Jurnal baru: ' . $request->description);

        return redirect()->route('pengurus.akuntansi.jurnal')
            ->with('success', 'Jurnal berhasil disimpan.');
    }

    public function bukuBesar(Request $request): View
    {
        $coaList = Coa::active()->orderBy('code')->get();
        $selectedCoa = $request->coa_id ? Coa::find($request->coa_id) : null;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $data = null;
        if ($selectedCoa || $request->has('show_all')) {
            $service = app(AccountingService::class);
            $data = $service->getBukuBesar(
                auth()->user()->organization_id,
                $selectedCoa?->id,
                $startDate,
                $endDate
            );
        }

        return view('pengurus.akuntansi.bukubesar', compact('coaList', 'selectedCoa', 'startDate', 'endDate', 'data'));
    }

    public function neracaSaldo(Request $request): View
    {
        $service = app(AccountingService::class);
        $data = $service->getNeracaSaldo(
            auth()->user()->organization_id,
            $request->date
        );

        $totalDebit = collect($data)->sum('debit');
        $totalKredit = collect($data)->sum('kredit');

        return view('pengurus.akuntansi.neracasaldo', compact('data', 'totalDebit', 'totalKredit'));
    }

    public function labaRugi(Request $request): View
    {
        $service = app(AccountingService::class);
        $data = $service->getLabaRugi(
            auth()->user()->organization_id,
            $request->start_date,
            $request->end_date
        );

        return view('pengurus.akuntansi.labarugi', compact('data'));
    }
}
