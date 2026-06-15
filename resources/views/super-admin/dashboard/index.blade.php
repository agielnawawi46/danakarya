@extends('layouts.app')

@section('sidebar')
    @include('layouts.sidebar.super-admin')
@endsection

@section('content')
<div class="px-6 py-6 space-y-6" x-data="superAdminDashboard()">

    {{-- Alert Messages --}}
    <template x-teleport="body">
        <div x-show="showAlert" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4" class="fixed bottom-8 right-8 z-[100]" @click="showAlert = false" style="display: none;">
            <div :class="alertType === 'success' ? 'bg-emerald-600' : 'bg-red-500'" class="flex items-center gap-3 px-6 py-4 rounded-2xl text-white text-sm font-bold shadow-2xl cursor-pointer">
                <template x-if="alertType === 'success'">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <template x-if="alertType === 'error'">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </template>
                <span x-text="alertMessage"></span>
            </div>
        </div>
    </template>

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Dashboard</h1>
            <p class="text-sm font-medium text-slate-500 mt-0.5">Overview dan manajemen pengguna sistem</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-model="searchQuery" @input.debounce.300ms="searchUsers" placeholder="Cari pengguna..." class="w-56 bg-white border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm font-medium text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ $totalUsers }}</p>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Total Pengguna</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ $totalAdmins }}</p>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Admin</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ $totalPengurus }}</p>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Pengurus</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-cyan-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ $totalPengawas }}</p>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Pengawas</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ $totalAnggota }}</p>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Anggota</p>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="flex items-center gap-3">
        <button @click="addModalOpen = true"
            class="flex items-center gap-2 px-5 py-3 bg-blue-600 text-white font-black rounded-xl hover:bg-blue-700 transition-all active:scale-[0.98] text-[11px] uppercase tracking-wider shadow-lg shadow-blue-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Tambah Pengguna
        </button>
        <button @click="settingsModalOpen = true"
            class="flex items-center gap-2 px-5 py-3 bg-white border-2 border-slate-200 text-slate-700 font-black rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all active:scale-[0.98] text-[11px] uppercase tracking-wider shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Pengaturan Perusahaan
        </button>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-slate-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-black text-slate-800">Daftar Pengguna</h2>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $users->total() }} pengguna terdaftar</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if ($search)
                <a href="{{ route('super-admin.dashboard') }}" class="text-[10px] font-black text-blue-600 hover:text-blue-700 uppercase tracking-wider transition-colors">Reset</a>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-wider text-slate-400">Pengguna</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-wider text-slate-400">Email</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-wider text-slate-400">Role</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-wider text-slate-400">Status</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-wider text-slate-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($users as $user)
                    <tr class="group hover:bg-blue-50/20 transition-all duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center font-black text-slate-600 text-sm shrink-0 group-hover:from-blue-600 group-hover:to-blue-700 group-hover:text-white transition-all duration-300 shadow-sm">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800">{{ $user->name }}</p>
                                    <p class="text-[10px] font-bold text-slate-400">{{ $user->member_code ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-slate-500">{{ $user->email }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @foreach ($user->roles as $role)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-black rounded-lg border uppercase tracking-wide
                                {{ $role->name === 'super_admin' ? 'bg-blue-50 text-blue-700 border-blue-200' : '' }}
                                {{ $role->name === 'admin' ? 'bg-purple-50 text-purple-700 border-purple-200' : '' }}
                                {{ $role->name === 'pengurus' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                {{ $role->name === 'pengawas' ? 'bg-cyan-50 text-cyan-700 border-cyan-200' : '' }}
                                {{ $role->name === 'anggota' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}">
                                <span class="w-1.5 h-1.5 rounded-full
                                    {{ $role->name === 'super_admin' ? 'bg-blue-500' : '' }}
                                    {{ $role->name === 'admin' ? 'bg-purple-500' : '' }}
                                    {{ $role->name === 'pengurus' ? 'bg-amber-500' : '' }}
                                    {{ $role->name === 'pengawas' ? 'bg-cyan-500' : '' }}
                                    {{ $role->name === 'anggota' ? 'bg-emerald-500' : '' }}"></span>
                                {{ $role->name === 'super_admin' ? 'Super Admin' : ($role->name === 'admin' ? 'Admin' : ($role->name === 'pengurus' ? 'Pengurus' : ($role->name === 'pengawas' ? 'Pengawas' : 'Anggota'))) }}
                            </span>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-[10px] font-black rounded-lg {{ $user->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $user->status === 'active' ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                {{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                @if (!$user->hasRole('super_admin'))
                                <button @click="openEdit({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}', '{{ $user->roles->first()?->name ?? '' }}')"
                                    class="p-2 text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-600 hover:text-white transition-all active:scale-90">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button @click="confirmDelete({{ $user->id }}, '{{ $user->name }}')"
                                    class="p-2 text-rose-600 bg-rose-50 rounded-lg hover:bg-rose-600 hover:text-white transition-all active:scale-90">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                @else
                                <span class="text-[10px] font-black text-blue-400 uppercase tracking-wider">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <p class="text-sm font-bold text-slate-400">{{ $search ? 'Tidak ada pengguna yang cocok dengan pencarian.' : 'Belum ada pengguna terdaftar.' }}</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
        <div class="px-6 py-4 border-t border-slate-50 bg-slate-50/30">
            {{ $users->links() }}
        </div>
        @endif
    </div>

{{-- ================= MODAL TAMBAH PENGGUNA ================= --}}
<div x-show="addModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="addModalOpen = false">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="addModalOpen = false"></div>
    <div x-show="addModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full">
        <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-gradient-to-r from-blue-50/40 to-transparent rounded-t-2xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-slate-800">Tambah Pengguna</h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Buat akun admin/pengurus/pengawas</p>
                </div>
            </div>
            <button @click="addModalOpen = false" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('super-admin.store-admin') }}" class="p-8 space-y-4">
            @csrf
            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all"
                    placeholder="Nama lengkap">
                @error('name') <p class="text-[10px] font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all"
                    placeholder="email@koperasi.id">
                @error('email') <p class="text-[10px] font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Role</label>
                <select name="role" required
                    class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                    <option value="admin">Admin</option>
                    <option value="pengurus">Pengurus</option>
                    <option value="pengawas">Pengawas</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all"
                        placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;">
                    @error('password') <p class="text-[10px] font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Konfirmasi</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all"
                        placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="button" @click="addModalOpen = false"
                    class="flex-1 py-3 bg-white border-2 border-slate-200 text-slate-600 font-black rounded-xl hover:bg-slate-50 transition text-[10px] uppercase tracking-wider">Batal</button>
                <button type="submit"
                    class="flex-[2] py-3 bg-blue-600 text-white font-black rounded-xl hover:bg-blue-700 transition-all active:scale-[0.98] text-[10px] uppercase tracking-wider shadow-lg shadow-blue-500/20">Tambah Pengguna</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL PENGATURAN PERUSAHAAN ================= --}}
<div x-show="settingsModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" @keydown.escape.window="settingsModalOpen = false">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="settingsModalOpen = false"></div>
    <div x-show="settingsModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full my-8">
        <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-gradient-to-r from-blue-50/40 to-transparent rounded-t-2xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-slate-800">Profile Perusahaan</h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Informasi dan profil perusahaan</p>
                </div>
            </div>
            <button @click="settingsModalOpen = false" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-8 max-h-[65vh] overflow-y-auto">
            <form method="POST" action="{{ route('super-admin.settings.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Nama Koperasi</label>
                        <input type="text" name="name" value="{{ old('name', $organization->name) }}" class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Nama Perusahaan</label>
                        <input type="text" name="company_name" value="{{ old('company_name', $organization->company_name) }}" class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $organization->email) }}" class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $organization->phone) }}" class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Alamat</label>
                        <textarea name="address" rows="3" class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">{{ old('address', $organization->address) }}</textarea>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Website</label>
                        <input type="text" name="website" value="{{ old('website', $organization->website) }}" class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="button" @click="settingsModalOpen = false"
                        class="flex-1 py-3 bg-white border-2 border-slate-200 text-slate-600 font-black rounded-xl hover:bg-slate-50 transition text-[10px] uppercase tracking-wider">Batal</button>
                    <button type="submit"
                        class="flex-[2] py-3 bg-blue-600 text-white font-black rounded-xl hover:bg-blue-700 transition-all active:scale-[0.98] text-[10px] uppercase tracking-wider shadow-lg shadow-blue-500/20">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="editModalOpen = false">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="editModalOpen = false"></div>
    <div x-show="editModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="relative bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-base font-black text-slate-800">Edit Pengguna</h3>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Ubah data dan role pengguna</p>
            </div>
            <button @click="editModalOpen = false" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form :action="editFormAction" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" x-model="editName" required
                        class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Email</label>
                    <input type="email" name="email" x-model="editEmail" required
                        class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-1">Role</label>
                    <select name="role" x-model="editRole" required
                        class="w-full bg-slate-50 border-2 border-transparent rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                        <option value="admin">Admin</option>
                        <option value="pengurus">Pengurus</option>
                        <option value="pengawas">Pengawas</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-3 justify-end mt-6">
                <button type="button" @click="editModalOpen = false"
                    class="px-5 py-2.5 bg-white border-2 border-slate-200 text-slate-600 font-black rounded-xl hover:bg-slate-50 transition text-[10px] uppercase tracking-wider">Batal</button>
                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 text-white font-black rounded-xl hover:bg-blue-700 transition text-[10px] uppercase tracking-wider shadow-lg shadow-blue-500/20">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="deleteModalOpen = false">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="deleteModalOpen = false"></div>
    <div x-show="deleteModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="relative bg-white rounded-2xl p-6 max-w-sm w-full shadow-2xl text-center">
        <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </div>
        <h3 class="text-base font-black text-slate-800 mb-1">Hapus Pengguna</h3>
        <p class="text-sm font-medium text-slate-500 mb-2">Yakin ingin menghapus <span class="font-black text-slate-700" x-text="deleteName"></span>?</p>
        <p class="text-[10px] font-bold text-red-500 mb-6">Tindakan ini tidak dapat dibatalkan.</p>
        <div class="flex gap-3 justify-center">
            <button @click="deleteModalOpen = false"
                class="px-5 py-2.5 bg-white border-2 border-slate-200 text-slate-600 font-black rounded-xl hover:bg-slate-50 transition text-[10px] uppercase tracking-wider">Batal</button>
            <form :action="deleteFormAction" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-5 py-2.5 bg-red-600 text-white font-black rounded-xl hover:bg-red-700 transition text-[10px] uppercase tracking-wider shadow-lg shadow-red-500/20">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

</div>

<style>
    [x-cloak] { display: none !important; }

    .pagination {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .pagination .page-item {
        display: inline-flex;
    }
    .pagination .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 8px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        color: #64748b;
        background: white;
        transition: all 0.2s;
    }
    .pagination .page-link:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #334155;
    }
    .pagination .active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }
    .pagination .disabled .page-link {
        opacity: 0.4;
        pointer-events: none;
    }
</style>

<script>
function superAdminDashboard() {
    return {
        searchQuery: '{{ $search ?? '' }}',
        addModalOpen: false,
        settingsModalOpen: false,
        editModalOpen: false,
        editFormAction: '',
        editName: '',
        editEmail: '',
        editRole: 'admin',
        deleteModalOpen: false,
        deleteFormAction: '',
        deleteName: '',
        showAlert: {{ session('status') ? 'true' : 'false' }},
        alertType: '{{ session('status') ? 'success' : (session('error') ? 'error' : '') }}',
        alertMessage: '{{ session('status') ?? session('error') ?? '' }}',

        searchUsers() {
            if (this.searchQuery.trim()) {
                window.location.href = '{{ route("super-admin.dashboard") }}?search=' + encodeURIComponent(this.searchQuery.trim());
            } else {
                window.location.href = '{{ route("super-admin.dashboard") }}';
            }
        },

        openEdit(id, name, email, role) {
            this.editFormAction = '/super-admin/dashboard/user/' + id;
            this.editName = name;
            this.editEmail = email;
            this.editRole = role || 'admin';
            this.editModalOpen = true;
        },

        confirmDelete(id, name) {
            this.deleteFormAction = '/super-admin/dashboard/user/' + id;
            this.deleteName = name;
            this.deleteModalOpen = true;
        }
    }
}
</script>
@endsection
