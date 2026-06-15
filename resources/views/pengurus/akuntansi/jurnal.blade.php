@php
    $title = 'Jurnal Umum';
@endphp
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Jurnal Umum</h1>
            <p class="text-gray-500 mt-1">Catat transaksi akuntansi harian</p>
        </div>
        <button onclick="showModal('createJournalModal')" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition shadow-sm text-sm">+ Jurnal Baru</button>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Riwayat Jurnal</h2>
            <div class="text-sm text-gray-500">Debit: <span class="font-semibold text-blue-600">Rp {{ number_format($totalDebit, 0, ',', '.') }}</span> | Kredit: <span class="font-semibold text-blue-600">Rp {{ number_format($totalKredit, 0, ',', '.') }}</span></div>
        </div>
        <div class="p-8">
            @if($entries->count() > 0)
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 font-semibold text-xs uppercase tracking-wider">
                            <th class="pb-3 pr-4">No. Jurnal</th>
                            <th class="pb-3 pr-4">Tanggal</th>
                            <th class="pb-3 pr-4">Akun</th>
                            <th class="pb-3 pr-4">Deskripsi</th>
                            <th class="pb-3 pr-4">Debit</th>
                            <th class="pb-3 pr-4">Kredit</th>
                            <th class="pb-3 pr-4">Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($entries as $e)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-xs text-gray-600">{{ $e->journal_no }}</td>
                                <td class="py-3 pr-4 text-gray-700">{{ $e->date->format('d/m/Y') }}</td>
                                <td class="py-3 pr-4">
                                    <span class="font-medium text-gray-900">{{ $e->coa->code }}</span>
                                    <span class="text-gray-500 text-xs"> - {{ $e->coa->name }}</span>
                                </td>
                                <td class="py-3 pr-4 text-gray-600 max-w-xs truncate">{{ $e->description }}</td>
                                <td class="py-3 pr-4 font-mono">{{ $e->type === 'debit' ? 'Rp '.number_format($e->amount, 0, ',', '.') : '-' }}</td>
                                <td class="py-3 pr-4 font-mono">{{ $e->type === 'kredit' ? 'Rp '.number_format($e->amount, 0, ',', '.') : '-' }}</td>
                                <td class="py-3 pr-4 text-gray-500">{{ $e->creator->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-6">{{ $entries->links() }}</div>
            @else
                <p class="text-center text-gray-400 py-8">Belum ada jurnal hari ini.</p>
            @endif
        </div>
    </div>
</div>

{{-- Create Journal Modal --}}
<div id="createJournalModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-2xl w-full mx-4 shadow-2xl max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Jurnal Baru</h3>
        <form method="POST" action="{{ route('pengurus.akuntansi.jurnal.store') }}">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <input type="text" name="description" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Deskripsi transaksi">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-3">Entri Jurnal</label>
                <div id="entries-wrapper">
                    <div class="entry-row grid grid-cols-12 gap-3 mb-3">
                        <div class="col-span-5">
                            <select name="entries[0][coa_id]" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih Akun</option>
                                @foreach($coaList as $coa)
                                    <option value="{{ $coa->id }}">[{{ $coa->code }}] {{ $coa->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2">
                            <select name="entries[0][type]" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="debit">Debit</option>
                                <option value="kredit">Kredit</option>
                            </select>
                        </div>
                        <div class="col-span-4">
                            <input type="number" name="entries[0][amount]" step="0.01" min="0" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Jumlah">
                        </div>
                        <div class="col-span-1 flex items-center">
                            <button type="button" onclick="addEntry()" class="text-blue-600 hover:text-blue-800 p-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-1">Minimal 2 entri (debit & kredit harus balance).</p>
            </div>

            <div class="flex gap-3 justify-end mt-6">
                <button type="button" onclick="hideModal('createJournalModal')" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition text-sm">Batal</button>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition text-sm">Simpan Jurnal</button>
            </div>
        </form>
    </div>
</div>

<script>
let entryIndex = 1;
function addEntry() {
    const wrapper = document.getElementById('entries-wrapper');
    const row = document.createElement('div');
    row.className = 'entry-row grid grid-cols-12 gap-3 mb-3';
    row.innerHTML = `
        <div class="col-span-5">
            <select name="entries[${entryIndex}][coa_id]" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Pilih Akun</option>
                @foreach($coaList as $coa)
                    <option value="{{ $coa->id }}">[{{ $coa->code }}] {{ $coa->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-2">
            <select name="entries[${entryIndex}][type]" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="debit">Debit</option>
                <option value="kredit">Kredit</option>
            </select>
        </div>
        <div class="col-span-4">
            <input type="number" name="entries[${entryIndex}][amount]" step="0.01" min="0" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Jumlah">
        </div>
        <div class="col-span-1 flex items-center">
            <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700 p-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>`;
    wrapper.appendChild(row);
    entryIndex++;
}
function showModal(id) { document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
function hideModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }
</script>
@endsection