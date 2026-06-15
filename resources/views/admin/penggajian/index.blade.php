@extends('layouts.app')

@section('sidebar')
    @include('layouts.sidebar.admin')
@endsection

@section('content')

<div x-data="payrollManager()" class="px-8 py-8 space-y-8 animate-fade-in">

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-6 py-4 text-emerald-700 text-sm font-bold shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-2xl px-6 py-4 text-red-600 text-sm font-bold shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Penggajian</h1>
            <p class="text-slate-500 font-medium">Proses dan riwayat penggajian anggota koperasi</p>
        </div>
        @if(!$sudahDiproses && count($previewAnggota) > 0)
            <form action="{{ route('admin.penggajian.batch') }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Proses payroll untuk semua anggota aktif?')"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all active:scale-95 text-xs uppercase tracking-wider shadow-lg shadow-blue-500/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Proses Semua
                </button>
            </form>
        @elseif($sudahDiproses)
            <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-2xl border border-emerald-200">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Payroll {{ now()->format('F Y') }} sudah diproses
            </div>
        @endif
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="group relative bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-28 h-28 bg-blue-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-blue-100"></div>
            <div class="relative z-10 flex items-start justify-between">
                <div class="space-y-3">
                    <p class="text-2xl font-black text-slate-900 tabular-nums">Rp {{ number_format($totalPengeluaran + $totalProcessed) }}</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Total Pengeluaran</p>
                </div>
                <div class="p-4 bg-blue-100 text-blue-600 rounded-2xl shadow-sm group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
            </div>
        </div>

        <div class="group relative bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-28 h-28 bg-rose-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-rose-100"></div>
            <div class="relative z-10 flex items-start justify-between">
                <div class="space-y-3">
                    <p class="text-2xl font-black text-rose-600 tabular-nums">Rp {{ number_format($totalPotongan) }}</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Total Potongan</p>
                </div>
                <div class="p-4 bg-rose-100 text-rose-600 rounded-2xl shadow-sm group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                </div>
            </div>
        </div>

        <div class="group relative bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-28 h-28 bg-purple-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-purple-100"></div>
            <div class="relative z-10 flex items-start justify-between">
                <div class="space-y-3">
                    <p class="text-2xl font-black text-slate-900 tabular-nums">{{ $payrolls->total() }}</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Riwayat Payroll</p>
                </div>
                <div class="p-4 bg-purple-100 text-purple-600 rounded-2xl shadow-sm group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </div>

        <div class="group relative bg-white p-7 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-28 h-28 bg-emerald-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-emerald-100"></div>
            <div class="relative z-10 flex items-start justify-between">
                <div class="space-y-3">
                    <p class="text-2xl font-black text-slate-900 tabular-nums">{{ count($previewAnggota) }}</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Anggota Aktif</p>
                </div>
                <div class="p-4 bg-emerald-100 text-emerald-600 rounded-2xl shadow-sm group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Preview Payroll Bulan Ini --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-50 flex items-center justify-between bg-gradient-to-r from-blue-50/30 to-transparent">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-black text-slate-800">Preview Payroll {{ now()->format('F Y') }}</h2>
                    <p class="text-[10px] font-semibold text-slate-400">{{ count($previewAnggota) }} anggota aktif</p>
                </div>
            </div>
            <div class="flex gap-1.5 text-[10px] font-bold text-slate-400">
                <span class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-lg">Gaji Pokok</span>
                <span class="px-2.5 py-1 bg-rose-50 text-rose-600 rounded-lg">Potongan</span>
                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg">Bersih</span>
            </div>
        </div>

        <div class="overflow-x-auto max-h-80 overflow-y-auto custom-scrollbar">
            <table class="w-full">
                <thead class="bg-slate-50/50 sticky top-0">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Anggota</th>
                        <th class="px-6 py-3.5 text-right text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Gaji Pokok</th>
                        <th class="px-6 py-3.5 text-right text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Pot. Wajib</th>
                        <th class="px-6 py-3.5 text-right text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Gaji Bersih</th>
                        <th class="px-6 py-3.5 text-center text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($previewAnggota as $a)
                    <tr class="hover:bg-blue-50/30 transition-all duration-300">
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center font-black text-slate-600 text-xs shrink-0">{{ strtoupper(substr($a['name'], 0, 2)) }}</div>
                                <span class="text-sm font-bold text-slate-700">{{ $a['name'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-right text-sm font-bold text-slate-800">Rp {{ number_format($a['base_salary']) }}</td>
                        <td class="px-6 py-3.5 text-right text-sm font-bold text-rose-600">- Rp {{ number_format($a['wajib_deduction']) }}</td>
                        <td class="px-6 py-3.5 text-right text-sm font-black text-emerald-600">Rp {{ number_format($a['net_salary']) }}</td>
                        <td class="px-6 py-3.5 text-center">
                            @if($a['already_processed'])
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-bold bg-slate-100 text-slate-500 rounded-xl border border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                    Menunggu
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm font-bold text-slate-400">Tidak ada anggota aktif</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(!$sudahDiproses && count($previewAnggota) > 0)
        <div class="px-8 py-4 border-t border-slate-50 flex items-center justify-between bg-slate-50/30">
            <p class="text-[10px] font-semibold text-slate-400">Sistem akan memproses otomatis tiap tanggal {{ $org?->payroll_date ?? '25' }}</p>
            <form action="{{ route('admin.penggajian.batch') }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Proses payroll untuk semua anggota aktif?')"
                        class="px-5 py-2.5 bg-blue-600 text-white text-[10px] font-bold rounded-2xl hover:bg-blue-700 transition-all active:scale-95 uppercase tracking-wider shadow-md">
                    Proses Semua
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Riwayat Penggajian --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-base font-black text-slate-800">Riwayat Penggajian</h2>
                    <p class="text-[10px] font-semibold text-slate-400">Histori payroll anggota</p>
                </div>
            </div>
            <div class="flex items-center gap-1 bg-white px-3 py-1.5 rounded-xl border border-slate-200">
                <select x-model="filterBulan" class="bg-transparent font-bold text-slate-700 outline-none text-[10px] cursor-pointer py-0.5">
                    <option value="all">Semua Bulan</option>
                    <template x-for="(nama, kode) in namaBulan" :key="kode">
                        <option :value="kode" x-text="nama"></option>
                    </template>
                </select>
                <span class="text-slate-300">|</span>
                <select x-model="filterTahun" class="bg-transparent font-bold text-slate-700 outline-none text-[10px] cursor-pointer py-0.5">
                    <option value="all">Semua Tahun</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Anggota</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Periode</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Gaji Pokok</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Potongan</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Bersih</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Status</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($payrolls as $p)
                    <tr class="hover:bg-blue-50/30 transition-all duration-300"
                        x-show="(filterBulan === 'all' || filterBulan === '{{ str_pad((string)$p->period_month, 2, '0', STR_PAD_LEFT) }}') && (filterTahun === 'all' || filterTahun === '{{ $p->period_year }}')">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center font-black text-slate-600 text-xs shrink-0">{{ strtoupper(substr($p->user->name ?? '?', 0, 2)) }}</div>
                                <span class="text-sm font-bold text-slate-700">{{ $p->user->name ?? '—' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center text-xs font-bold text-slate-500">{{ $p->period_month }}/{{ $p->period_year }}</td>
                        <td class="px-6 py-4 text-right text-sm font-bold text-slate-800">Rp {{ number_format($p->base_salary) }}</td>
                        <td class="px-6 py-4 text-right text-sm font-bold text-rose-600">- Rp {{ number_format($p->wajib_deduction) }}</td>
                        <td class="px-6 py-4 text-right text-sm font-black text-emerald-600">Rp {{ number_format($p->net_salary) }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-bold rounded-xl border
                                {{ $p->status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($p->status === 'processed' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-amber-50 text-amber-700 border-amber-200') }}">
                                <span class="w-1.5 h-1.5 rounded-full
                                    {{ $p->status === 'paid' ? 'bg-emerald-500' : ($p->status === 'processed' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                                {{ $p->status === 'paid' ? 'Dibayar' : ($p->status === 'processed' ? 'Diproses' : 'Pending') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button class="p-2 text-slate-400 bg-slate-50 rounded-xl hover:bg-blue-600 hover:text-white transition-all active:scale-90" title="Cetak Slip">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-sm font-bold text-slate-400">Belum ada riwayat penggajian</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    @keyframes fade-in { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<script>
function payrollManager() {
    return {
        filterBulan: 'all',
        filterTahun: 'all',
        namaBulan: {
            '01': 'Januari', '02': 'Februari', '03': 'Maret', '04': 'April',
            '05': 'Mei', '06': 'Juni', '07': 'Juli', '08': 'Agustus',
            '09': 'September', '10': 'Oktober', '11': 'November', '12': 'Desember'
        }
    }
}
</script>

@endsection
