@extends('layouts.app')

@section('sidebar')
    @include('layouts.sidebar.admin')
@endsection

@section('content')

<div class="px-8 py-8 space-y-8 animate-fade-in">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Dashboard Admin</h1>
            <p class="text-slate-500 font-medium">
                {{ $organization?->name ?? 'Koperasi' }} &middot; Periode {{ date('Y') }}
            </p>
        </div>
        <div class="flex items-center gap-3 bg-white px-4 py-2.5 rounded-2xl border border-slate-100 shadow-sm">
            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
            <span class="text-xs font-bold text-slate-600">Sistem Operasional Aktif</span>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Card 1: Anggota --}}
        <div class="group relative bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-emerald-100"></div>
            <div class="relative z-10 space-y-6">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 group-hover:text-emerald-700 transition-colors">Anggota</p>
                    <div class="p-4 bg-emerald-100 text-emerald-600 rounded-2xl shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tabular-nums">{{ $totalAnggota }}
                        <span class="text-sm text-slate-400 font-bold uppercase tracking-widest">Total</span>
                    </h2>
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black bg-emerald-100/50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                            {{ $anggotaAktif }} Aktif
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">
                            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                            {{ $anggotaNonaktif }} Nonaktif
                        </span>
                        @if($newAnggotaThisMonth > 0)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black bg-blue-100/50 text-blue-700 border border-blue-200">
                            +{{ $newAnggotaThisMonth }} Baru
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Payroll --}}
        <div class="group relative bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-blue-100"></div>
            <div class="relative z-10 space-y-6">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 group-hover:text-blue-700 transition-colors">Payroll Bulan Ini</p>
                    <div class="p-4 bg-blue-100 text-blue-600 rounded-2xl shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    @if($payrollSudahDiproses)
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black bg-emerald-100/50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                            Sudah Diproses
                        </span>
                    </div>
                    @else
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black bg-amber-100/50 text-amber-700 border border-amber-200">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                            Belum Diproses
                        </span>
                    </div>
                    @endif
                    <h2 class="text-3xl font-black text-slate-800 tabular-nums">Rp {{ number_format($totalGaji, 0, ',', '.') }}
                        <span class="text-sm text-slate-400 font-bold uppercase tracking-widest">Total</span>
                    </h2>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="text-xs font-bold text-slate-500">
                            {{ $jumlahAnggotaDiproses }} Anggota
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Konfigurasi --}}
        <div class="group relative bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-32 h-32 bg-amber-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-amber-100"></div>
            <div class="relative z-10 space-y-6">
                <div class="flex items-center justify-between">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 group-hover:text-amber-700 transition-colors">Konfigurasi Koperasi</p>
                    <div class="p-4 bg-amber-100 text-amber-600 rounded-2xl shadow-sm">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-bold text-slate-500">Simpanan Wajib</span>
                        <span class="font-black text-slate-800">Rp {{ number_format($organization?->wajib_amount ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-bold text-slate-500">Bunga Pinjaman</span>
                        <span class="font-black text-slate-800">{{ $organization?->bunga_rate ?? 0 }}%</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-bold text-slate-500">Tanggal Payroll</span>
                        <span class="font-black text-slate-800">Tgl {{ $organization?->payroll_date ?? '25' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-bold text-slate-500">Max Tenor</span>
                        <span class="font-black text-slate-800">{{ $organization?->max_tenor ?? 0 }} Bulan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ANGGOTA TERBARU --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-slate-900 rounded-[1.3rem] flex items-center justify-center text-white shadow-xl shadow-slate-200">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-black text-slate-800 tracking-tight">Anggota Terbaru</h2>
                    <p class="text-sm text-slate-400 font-medium">{{ $recentAnggota->count() }} anggota terakhir bergabung</p>
                </div>
            </div>
            <a href="/admin/pengguna" class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-600 hover:text-blue-800 transition-all">
                Kelola Anggota &rarr;
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-4 text-left text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Nama</th>
                        <th class="px-8 py-4 text-left text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Kode</th>
                        <th class="px-8 py-4 text-left text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Email</th>
                        <th class="px-8 py-4 text-center text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Status</th>
                        <th class="px-8 py-4 text-right text-[10px] font-black uppercase tracking-[0.15em] text-slate-400">Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($recentAnggota as $anggota)
                    <tr class="group hover:bg-blue-50/30 transition-all duration-300">
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gradient-to-br from-slate-100 to-slate-200 rounded-xl flex items-center justify-center font-black text-slate-600 text-xs">
                                    {{ strtoupper(substr($anggota->name, 0, 2)) }}
                                </div>
                                <span class="font-bold text-slate-800">{{ $anggota->name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-4 font-mono text-sm font-bold text-slate-500">{{ $anggota->member_code ?? '-' }}</td>
                        <td class="px-8 py-4 text-sm font-medium text-slate-500">{{ $anggota->email }}</td>
                        <td class="px-8 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-black {{ $anggota->status === 'active' ? 'bg-emerald-100/50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $anggota->status === 'active' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                {{ ucfirst($anggota->status ?? 'nonaktif') }}
                            </span>
                        </td>
                        <td class="px-8 py-4 text-right text-sm font-bold text-slate-500">{{ $anggota->join_date?->format('d M Y') ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-12 text-center font-bold text-slate-400 italic">Belum ada anggota.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }
</style>

@endsection
