@extends('layouts.app')

@section('sidebar')
    @include('layouts.sidebar.admin')
@endsection

@section('content')

@php
    $authUser = auth()->user();
@endphp

<div class="px-8 py-8 space-y-8 animate-fade-in" x-data="{ tab: 'profil' }">

    {{-- SUCCESS ALERT --}}
    <div x-show="$store.alerts?.success" x-transition:enter="transition ease-out duration-300" x-transition:leave="transition ease-in duration-200" x-cloak>
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-6 py-4 text-emerald-700 text-sm font-bold shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span x-text="$store.alerts.success"></span>
        </div>
    </div>

    {{-- ERROR ALERT --}}
    <div x-show="$store.alerts?.error" x-transition:enter="transition ease-out duration-300" x-transition:leave="transition ease-in duration-200" x-cloak>
        <div class="bg-red-50 border border-red-200 rounded-2xl px-6 py-4 text-red-600 text-sm font-bold shadow-sm">
            <template x-for="err in $store.alerts.error" :key="err">
                <p x-text="err"></p>
            </template>
        </div>
    </div>

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Profil Akun</h1>
            <p class="text-slate-500 font-medium">Informasi personal dan keamanan akun Anda.</p>
        </div>
    </div>

    {{-- TAB BUTTONS --}}
    <div class="flex items-center gap-2 bg-white p-1.5 rounded-2xl shadow-sm border border-slate-100 w-fit">
        <button @click="tab = 'profil'"
                :class="tab === 'profil' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'text-slate-500 hover:text-slate-800'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-xs font-black transition-all">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Profil Saya
        </button>
        <button @click="tab = 'keamanan'"
                :class="tab === 'keamanan' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'text-slate-500 hover:text-slate-800'"
                class="flex items-center gap-2 px-5 py-3 rounded-xl text-xs font-black transition-all">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Keamanan
        </button>
    </div>

    {{-- TAB: PROFIL --}}
    <div x-show="tab === 'profil'" x-transition:enter="transition ease-out duration-200" class="space-y-6">

        {{-- Profile Card --}}
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-10">
                {{-- Avatar + Nama --}}
                <div class="flex flex-col sm:flex-row items-center gap-8 pb-8 border-b border-slate-50">
                    <div class="w-28 h-28 bg-gradient-to-br from-blue-500 to-blue-700 rounded-[2rem] flex items-center justify-center font-black text-white text-5xl shadow-lg shadow-blue-200 shrink-0">
                        {{ strtoupper(substr($authUser->name, 0, 1)) }}
                    </div>
                    <div class="text-center sm:text-left">
                        <h2 class="text-2xl font-black text-slate-800">{{ $authUser->name }}</h2>
                        <div class="flex items-center gap-2 mt-1.5 justify-center sm:justify-start">
                            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ $authUser->roles->first()->name ?? 'Admin' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Info Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8">
                    <div class="space-y-1.5">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Nama Lengkap</p>
                        <p class="text-base font-bold text-slate-800">{{ $authUser->name }}</p>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Alamat Email</p>
                        <p class="text-base font-bold text-slate-800">{{ $authUser->email }}</p>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">No. Telepon</p>
                        <p class="text-base font-bold text-slate-800">{{ $authUser->phone ?? '-' }}</p>
                    </div>
                    <div class="space-y-1.5">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Terdaftar Sejak</p>
                        <p class="text-base font-bold text-slate-800">{{ $authUser->created_at->format('d F Y') }}</p>
                    </div>
                </div>

                {{-- Edit Button --}}
                <div class="pt-8">
                    <button onclick="openEditModal()" class="inline-flex items-center gap-2 px-6 py-3.5 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-300 transition-all active:scale-95">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        Edit Profil
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB: KEAMANAN --}}
    <div x-show="tab === 'keamanan'" x-transition:enter="transition ease-out duration-200" x-cloak>
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-10 space-y-8">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-900 rounded-[1.3rem] flex items-center justify-center text-white shadow-lg shadow-slate-200">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-slate-800 tracking-tight">Ubah Kata Sandi</h2>
                        <p class="text-sm text-slate-400 font-medium">Pastikan kata sandi baru Anda kuat dan unik.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.profil.password') }}" class="max-w-md space-y-5">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Password Lama</label>
                        <input type="password" name="current_password" required
                               class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:border-blue-500 focus:bg-white focus:ring-0 transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Password Baru</label>
                        <input type="password" name="password" required
                               class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:border-blue-500 focus:bg-white focus:ring-0 transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:border-blue-500 focus:bg-white focus:ring-0 transition-all">
                    </div>
                    <button type="submit" class="w-full py-4 bg-slate-800 text-white font-black rounded-2xl hover:bg-slate-900 hover:shadow-xl hover:shadow-slate-200 transition-all active:scale-95">
                    Perbarui Kata Sandi
                </button>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT PROFIL --}}
    <div id="editModal" class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300 hidden">
        <div class="bg-white w-full max-w-xl rounded-[3rem] shadow-2xl p-10 border border-slate-100 relative overflow-hidden transition-all duration-500 scale-95 translate-y-10">
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-full -z-0"></div>

            <div class="relative z-10">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tight">Edit Profil</h3>
                        <p class="text-[10px] text-blue-600 font-black uppercase tracking-widest mt-1">Perbarui informasi akun</p>
                    </div>
                    <button onclick="closeEditModal()" class="text-slate-300 hover:text-rose-500 transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.profil.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $authUser->name }}" required
                               class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:border-blue-500 focus:bg-white focus:ring-0 transition-all">
                        @error('name') <p class="text-[10px] font-bold text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">No. Telepon</label>
                        <input type="text" name="phone" value="{{ $authUser->phone }}" placeholder="08xxxxxxxxxx"
                               class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-5 py-4 text-sm font-bold text-slate-700 placeholder:text-slate-300 focus:border-blue-500 focus:bg-white focus:ring-0 transition-all">
                        @error('phone') <p class="text-[10px] font-bold text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Email</label>
                        <input type="email" value="{{ $authUser->email }}" readonly
                               class="w-full bg-slate-100 border-2 border-transparent rounded-2xl px-5 py-4 text-sm font-bold text-slate-400 cursor-not-allowed">
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Email tidak dapat diubah</p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                        <button type="button" onclick="closeEditModal()"
                                class="flex-1 py-4 text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 transition-colors bg-slate-50 hover:bg-slate-100 rounded-2xl">
                            Batal
                        </button>
                        <button type="submit"
                                class="flex-[2] py-4 bg-blue-600 text-white font-black rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-300 transition-all active:scale-95">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

{{-- Alpine store untuk alert --}}
<script>
document.addEventListener('alpine:init', () => {
    Alpine.store('alerts', {
        success: '{{ session("success") }}' !== '' ? '{{ session("success") }}' : null,
        error: {!! json_encode($errors->any() ? $errors->all() : null) !!},
    });
});
</script>

<script>
function openEditModal() {
    const modal = document.getElementById('editModal');
    const content = modal.querySelector('div:first-child');
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
        content.classList.remove('scale-95', 'translate-y-10');
        content.classList.add('scale-100', 'translate-y-0');
    });
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    const content = modal.querySelector('div:first-child');
    content.classList.remove('scale-100', 'translate-y-0');
    content.classList.add('scale-95', 'translate-y-10');
    setTimeout(() => modal.classList.add('hidden'), 300);
}

document.addEventListener('click', function(event) {
    const modal = document.getElementById('editModal');
    if (!modal.classList.contains('hidden') && event.target === modal) {
        closeEditModal();
    }
});

document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('editModal');
    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeEditModal();
    }
});
</script>

<style>
    [x-cloak] { display: none !important; }
    @keyframes fade-in { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }
</style>

@endsection
