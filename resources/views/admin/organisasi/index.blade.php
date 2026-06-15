@extends('layouts.app')

@section('sidebar')
    @include('layouts.sidebar.admin')
@endsection

@section('content')

<div class="px-6 py-6 space-y-6 animate-fade-in" x-data="{
    savings: {{ $organisasi['shu_savings_allocation'] ?? 40 }},
    loans: {{ $organisasi['shu_loan_allocation'] ?? 30 }},
    reserve: {{ $organisasi['shu_reserve_allocation'] ?? 20 }},
    social: {{ $organisasi['shu_social_allocation'] ?? 10 }},
    get total() {
        return Number(this.savings) + Number(this.loans) + Number(this.reserve) + Number(this.social);
    }
}">

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-6 py-4 text-emerald-700 text-sm font-bold shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 rounded-2xl px-6 py-4 text-red-600 text-sm font-bold shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Aturan & Prosedur</h1>
            <p class="text-slate-500 font-medium">Konfigurasi yang mengendalikan logika sistem koperasi</p>
        </div>
        <button onclick="openProsedurModal()"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all active:scale-95 text-[10px] uppercase tracking-wider shadow-lg shadow-blue-500/20">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
            Prosedur Sistem
        </button>
    </div>

    {{-- Cards Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- LEFT: Identity Card --}}
        <div class="lg:col-span-4">
            <div class="group relative bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-6 h-full overflow-hidden hover:shadow-xl transition-all duration-500">
                <div class="absolute top-0 right-0 w-28 h-28 bg-blue-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-blue-100"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-1.5 h-1.5 rounded-full bg-blue-500"></div>
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400">Identitas Koperasi</span>
                    </div>
                    <h2 class="text-lg font-black text-slate-900 leading-tight">{{ $organisasi['nama'] ?? 'Belum Diisi' }}</h2>
                    <p class="text-xs font-bold text-blue-600 mt-1">{{ $organisasi['perusahaan'] ?? 'Perusahaan Utama' }}</p>

                    <div class="mt-4 space-y-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-600">{{ $organisasi['email'] ?? '-' }}</span>
                        </div>
                        @if($organisasi['phone'])
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-600">{{ $organisasi['phone'] }}</span>
                        </div>
                        @endif
                        @if($organisasi['website'])
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-600">{{ $organisasi['website'] }}</span>
                        </div>
                        @endif
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-600 line-clamp-2">{{ $organisasi['alamat'] ?? '-' }}</span>
                        </div>
                        @if($organisasi['bank_name'])
                        <div class="pt-3 border-t border-slate-100">
                            <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1.5">Rekening Transfer</p>
                            <div class="text-xs font-bold text-slate-700 space-y-0.5">
                                <p>{{ $organisasi['bank_name'] }} - {{ $organisasi['bank_account_number'] ?? '-' }}</p>
                                <p class="text-slate-500 text-[10px]">a/n {{ $organisasi['bank_account_name'] ?? '-' }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Rules Grid --}}
        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-6">

            {{-- Savings --}}
            <div class="group relative bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-5 flex flex-col overflow-hidden hover:shadow-xl transition-all duration-500">
                <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-emerald-100"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <span class="text-[8px] font-black text-emerald-600 uppercase tracking-wider bg-emerald-50 px-2 py-0.5 rounded-lg">Auto-Payroll</span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Pokok</span>
                            <span class="text-sm font-black text-slate-900">Rp {{ number_format($organisasi['pokok'] ?? 0) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Wajib</span>
                            <span class="text-sm font-black text-rose-600">Rp {{ number_format($organisasi['wajib'] ?? 0) }}</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-50 flex items-center gap-1.5">
                        <div class="w-1.5 h-1.5 rounded-full bg-rose-500"></div>
                        <p class="text-[9px] font-bold text-slate-400">Sinkron ke Slip Gaji</p>
                    </div>
                </div>
            </div>

            {{-- Loans --}}
            <div class="group relative bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-5 flex flex-col overflow-hidden hover:shadow-xl transition-all duration-500">
                <div class="absolute top-0 right-0 w-24 h-24 bg-amber-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-amber-100"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <span class="text-[8px] font-black text-amber-600 uppercase tracking-wider bg-amber-50 px-2 py-0.5 rounded-lg">Kredit</span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Bunga</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['bunga'] ?? '0' }}% <span class="text-[9px] font-normal text-slate-400">/bln</span></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Metode</span>
                            <span class="text-[10px] font-black text-slate-900 uppercase italic">{{ $organisasi['metode'] ?? '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Tenor</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['max_tenor'] ?? '12' }} <span class="text-[9px] font-normal text-slate-400">bln</span></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Plafon</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['max_loan_percentage'] ?? '200' }}%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Max Nominal</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['max_loan_amount'] > 0 ? 'Rp '.number_format($organisasi['max_loan_amount']) : '∞' }}</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-50 flex flex-wrap gap-1.5">
                        <span class="text-[8px] font-bold text-slate-400">Potong gaji tgl {{ $organisasi['tgl_tagihan'] }}</span>
                        @if($organisasi['require_active_member'])
                            <span class="text-[8px] font-bold text-blue-500 ml-auto">Anggota aktif</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Payroll --}}
            <div class="group relative bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-5 flex flex-col overflow-hidden hover:shadow-xl transition-all duration-500">
                <div class="absolute top-0 right-0 w-24 h-24 bg-purple-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-purple-100"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-[8px] font-black text-purple-600 uppercase tracking-wider bg-purple-50 px-2 py-0.5 rounded-lg">Payroll</span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Status</span>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold {{ $organisasi['payroll_enabled'] ? 'text-emerald-600' : 'text-slate-400' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $organisasi['payroll_enabled'] ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                {{ $organisasi['payroll_enabled'] ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Tanggal</span>
                            <span class="text-xs font-black text-slate-900">Tgl {{ $organisasi['payroll_date'] ?? '25' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Max Potongan</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['max_salary_deduction'] ?? '30' }}%</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-50 flex items-center gap-1.5">
                        <div class="w-1.5 h-1.5 rounded-full {{ $organisasi['payroll_enabled'] ? 'bg-emerald-500' : 'bg-slate-300' }}"></div>
                        <p class="text-[9px] font-bold text-slate-400">{{ $organisasi['payroll_enabled'] ? 'Potong gaji aktif' : 'Potong gaji nonaktif' }}</p>
                    </div>
                </div>
            </div>

            {{-- SHU --}}
            <div class="group relative bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-5 flex flex-col overflow-hidden hover:shadow-xl transition-all duration-500">
                <div class="absolute top-0 right-0 w-24 h-24 bg-rose-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-rose-100"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.003 9.003 0 003.055 11H11V3.055z"/></svg>
                        </div>
                        <span class="text-[8px] font-black text-rose-600 uppercase tracking-wider bg-rose-50 px-2 py-0.5 rounded-lg">SHU</span>
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Jasa Simpanan</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['shu_savings_allocation'] ?? '40' }}%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Jasa Pinjaman</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['shu_loan_allocation'] ?? '30' }}%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Cadangan</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['shu_reserve_allocation'] ?? '20' }}%</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500">Sosial</span>
                            <span class="text-xs font-black text-slate-900">{{ $organisasi['shu_social_allocation'] ?? '10' }}%</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-50 flex items-center justify-between">
                        <span class="text-[9px] font-bold text-slate-500">Total Alokasi</span>
                        <span class="text-xs font-black text-emerald-600">
                            {{ (($organisasi['shu_savings_allocation'] ?? 40) + ($organisasi['shu_loan_allocation'] ?? 30) + ($organisasi['shu_reserve_allocation'] ?? 20) + ($organisasi['shu_social_allocation'] ?? 10)) }}%
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- MODAL PROSEDUR SISTEM --}}
    <div id="prosedurModal" class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-md transition-all duration-300 hidden">
        <div class="bg-white w-full max-w-3xl rounded-[3rem] shadow-2xl border border-white/20 overflow-hidden transform transition-all duration-500 scale-95 translate-y-8">
            <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between bg-gradient-to-r from-white to-blue-50/30">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-800 tracking-tight">Prosedur Sistem</h3>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Aturan Keuangan & Potong Gaji</p>
                    </div>
                </div>
                <button onclick="closeProsedurModal()" class="p-2 hover:bg-red-50 hover:text-red-500 text-slate-400 rounded-xl transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.organisasi.update') }}" method="POST"
                  x-data="{ step: 1 }">
                @csrf
                @method('PUT')

                {{-- STEP INDICATOR --}}
                <div class="px-10 pt-6 pb-2">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black transition-all"
                                 :class="step === 1 ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400'">1</div>
                            <span class="text-[10px] font-black uppercase tracking-widest transition-colors"
                                  :class="step === 1 ? 'text-blue-600' : 'text-slate-300'">Simpanan & Pinjaman</span>
                        </div>
                        <div class="w-8 h-px bg-slate-200"></div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black transition-all"
                                 :class="step === 2 ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-slate-100 text-slate-400'">2</div>
                            <span class="text-[10px] font-black uppercase tracking-widest transition-colors"
                                  :class="step === 2 ? 'text-blue-600' : 'text-slate-300'">Payroll & SHU</span>
                        </div>
                    </div>
                </div>

                {{-- STEP 1: Simpanan + Pinjaman --}}
                <div x-show="step === 1" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-8"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="p-10 pt-4 space-y-6">

                    {{-- Savings Config --}}
                    <div class="bg-emerald-50/30 rounded-2xl p-6 border border-emerald-100/50">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Konfigurasi Simpanan</p>
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Pokok (Rp)</label>
                                <input type="number" name="pokok" value="{{ $organisasi['pokok'] ?? '' }}" class="w-full bg-white border border-emerald-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 transition-all" placeholder="0">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Wajib (Rp)</label>
                                <input type="number" name="wajib" value="{{ $organisasi['wajib'] ?? '' }}" class="w-full bg-white border border-emerald-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10 transition-all" placeholder="0">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Tgl Tagihan</label>
                                <select name="tgl_tagihan" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-all appearance-none cursor-pointer">
                                    @for($i=1; $i<=28; $i++) <option value="{{ $i }}" {{ ($organisasi['tgl_tagihan'] ?? '') == $i ? 'selected' : '' }}>Tanggal {{ $i }}</option> @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Loan Config --}}
                    <div class="bg-amber-50/30 rounded-2xl p-6 border border-amber-100/50">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Konfigurasi Pinjaman</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Bunga (%/bln)</label>
                                <input type="number" step="0.1" name="bunga" value="{{ $organisasi['bunga'] ?? '' }}" class="w-full bg-white border border-amber-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 transition-all" placeholder="0">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Metode Bunga</label>
                                <select name="metode" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-all appearance-none cursor-pointer">
                                    <option value="Flat Rate" {{ ($organisasi['metode'] ?? '') == 'Flat Rate' ? 'selected' : '' }}>Flat Rate</option>
                                    <option value="Efektif" {{ ($organisasi['metode'] ?? '') == 'Efektif' ? 'selected' : '' }}>Efektif</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-4 gap-3 mt-3">
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Max Tenor (bln)</label>
                                <input type="number" name="max_tenor" value="{{ $organisasi['max_tenor'] ?? '12' }}" class="w-full bg-white border border-amber-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 transition-all">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Max Plafon (%)</label>
                                <input type="number" step="0.1" name="max_loan_percentage" value="{{ $organisasi['max_loan_percentage'] ?? '200' }}" class="w-full bg-white border border-amber-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 transition-all">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Max Nominal (Rp)</label>
                                <input type="number" name="max_loan_amount" value="{{ $organisasi['max_loan_amount'] ?? '0' }}" class="w-full bg-white border border-amber-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 transition-all" placeholder="0">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Min Kas (Rp)</label>
                                <input type="number" name="minimum_cash_reserve" value="{{ $organisasi['minimum_cash_reserve'] ?? '0' }}" class="w-full bg-white border border-amber-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 transition-all">
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-2.5">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="require_active_member" value="0">
                                <input type="checkbox" name="require_active_member" value="1" class="sr-only peer" {{ $organisasi['require_active_member'] ? 'checked' : '' }}>
                                <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:bg-amber-500 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[1px] after:left-[1px] after:bg-white after:rounded-full after:h-[18px] after:w-[18px] after:transition-all"></div>
                            </label>
                            <span class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-500">Wajib Anggota Aktif</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-100">
                        <button type="button" onclick="closeProsedurModal()" class="px-8 py-4 text-slate-500 font-black text-[10px] uppercase tracking-[0.2em] hover:text-slate-700 transition-colors">Batal</button>
                        <button type="button" @click="step = 2"
                                class="px-10 py-4 bg-blue-600 text-white font-black text-[10px] uppercase tracking-[0.2em] rounded-2xl shadow-xl hover:bg-blue-700 transition-all active:scale-95 flex items-center gap-2">
                            Lanjut
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

                {{-- STEP 2: Payroll + SHU --}}
                <div x-show="step === 2" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-x-8"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     class="p-10 pt-4 space-y-6">

                    {{-- Payroll Config --}}
                    <div class="bg-purple-50/30 rounded-2xl p-6 border border-purple-100/50">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Konfigurasi Payroll</p>
                        </div>
                        <div class="flex items-center gap-2.5 mb-4">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="payroll_enabled" value="0">
                                <input type="checkbox" name="payroll_enabled" value="1" class="sr-only peer" {{ $organisasi['payroll_enabled'] ? 'checked' : '' }}>
                                <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:bg-purple-500 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[1px] after:left-[1px] after:bg-white after:rounded-full after:h-[18px] after:w-[18px] after:transition-all"></div>
                            </label>
                            <span class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-500">Aktifkan Payroll</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Tanggal Payroll</label>
                                <select name="payroll_date" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-all appearance-none cursor-pointer">
                                    @for($i=1; $i<=28; $i++) <option value="{{ $i }}" {{ ($organisasi['payroll_date'] ?? '25') == $i ? 'selected' : '' }}>Tanggal {{ $i }}</option> @endfor
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Max Potongan Gaji (%)</label>
                                <input type="number" step="0.1" name="max_salary_deduction" value="{{ $organisasi['max_salary_deduction'] ?? '30' }}" class="w-full bg-white border border-purple-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-500/10 transition-all">
                            </div>
                        </div>
                    </div>

                    {{-- SHU Config --}}
                    <div class="bg-rose-50/30 rounded-2xl p-6 border border-rose-100/50">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 bg-rose-100 rounded-lg flex items-center justify-center text-rose-600">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.003 9.003 0 003.055 11H11V3.055z"/></svg>
                            </div>
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Konfigurasi SHU</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Jasa Simpanan (%)</label>
                                <input type="number" step="0.1" name="shu_savings_allocation" x-model="savings" value="{{ $organisasi['shu_savings_allocation'] ?? '40' }}" class="w-full bg-white border border-rose-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/10 transition-all">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Jasa Pinjaman (%)</label>
                                <input type="number" step="0.1" name="shu_loan_allocation" x-model="loans" value="{{ $organisasi['shu_loan_allocation'] ?? '30' }}" class="w-full bg-white border border-rose-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/10 transition-all">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Dana Cadangan (%)</label>
                                <input type="number" step="0.1" name="shu_reserve_allocation" x-model="reserve" value="{{ $organisasi['shu_reserve_allocation'] ?? '20' }}" class="w-full bg-white border border-rose-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/10 transition-all">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Dana Sosial (%)</label>
                                <input type="number" step="0.1" name="shu_social_allocation" x-model="social" value="{{ $organisasi['shu_social_allocation'] ?? '10' }}" class="w-full bg-white border border-rose-200 rounded-2xl px-4 py-3 text-sm font-bold text-slate-800 outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/10 transition-all">
                            </div>
                        </div>
                        <div class="mt-4 p-3 rounded-xl font-bold text-xs text-center"
                             :class="total === 100 ? 'bg-emerald-100/50 text-emerald-700' : 'bg-rose-100/50 text-rose-700'">
                            Total Alokasi: <span x-text="total"></span>%
                            <span x-show="total !== 100" class="text-[9px] font-semibold block mt-0.5">Harus berjumlah 100%</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-100">
                        <button type="button" @click="step = 1"
                                class="px-8 py-4 text-slate-500 font-black text-[10px] uppercase tracking-[0.2em] hover:text-slate-700 transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            Kembali
                        </button>
                        <button type="submit" class="px-10 py-4 bg-slate-900 text-white font-black text-[10px] uppercase tracking-[0.2em] rounded-2xl shadow-xl hover:bg-blue-600 transition-all active:scale-95">Simpan Prosedur</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function openProsedurModal() {
    const modal = document.getElementById('prosedurModal');
    const content = modal.querySelector('div:first-child');
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
        content.classList.remove('scale-95', 'translate-y-8');
        content.classList.add('scale-100', 'translate-y-0');
    });
}

function closeProsedurModal() {
    const modal = document.getElementById('prosedurModal');
    const content = modal.querySelector('div:first-child');
    content.classList.remove('scale-100', 'translate-y-0');
    content.classList.add('scale-95', 'translate-y-8');
    setTimeout(() => modal.classList.add('hidden'), 300);
}

document.addEventListener('click', function(event) {
    const modal = document.getElementById('prosedurModal');
    if (!modal.classList.contains('hidden') && event.target === modal) {
        closeProsedurModal();
    }
});

document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('prosedurModal');
    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeProsedurModal();
    }
});
</script>

<style>
    [x-cloak] { display: none !important; }
    @keyframes fade-in { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

@endsection
