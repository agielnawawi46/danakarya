@extends('layouts.app')

@section('sidebar')
    @include('layouts.sidebar.admin')
@endsection

@section('content')

<div x-data="anggotaManager()" class="px-6 py-6 space-y-6 animate-fade-in">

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
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Data Anggota</h1>
            <p class="text-slate-500 font-medium">Kelola data dan status anggota koperasi</p>
        </div>
        <button @click="openForm()"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all active:scale-95 text-[10px] uppercase tracking-wider shadow-lg shadow-blue-500/20">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Anggota
        </button>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-3 gap-5">

        <div class="group relative bg-white p-5 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-blue-100"></div>
            <div class="relative z-10 flex items-start justify-between">
                <div class="space-y-2">
                    <p class="text-2xl font-black text-slate-900 tabular-nums">{{ $users->total() }}</p>
                    <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400">Total Anggota</p>
                </div>
                <div class="p-3 bg-blue-100 text-blue-600 rounded-xl shadow-sm group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="group relative bg-white p-5 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-emerald-100"></div>
            <div class="relative z-10 flex items-start justify-between">
                <div class="space-y-2">
                    <p class="text-2xl font-black text-emerald-600 tabular-nums">{{ $users->filter(fn($u) => $u['status'] === 'aktif')->count() }}</p>
                    <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400">Aktif</p>
                </div>
                <div class="p-3 bg-emerald-100 text-emerald-600 rounded-xl shadow-sm group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
            </div>
        </div>

        <div class="group relative bg-white p-5 rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-500">
            <div class="absolute top-0 right-0 w-24 h-24 bg-rose-50 rounded-bl-[80px] -z-0 transition-all duration-500 group-hover:scale-110 group-hover:bg-rose-100"></div>
            <div class="relative z-10 flex items-start justify-between">
                <div class="space-y-2">
                    <p class="text-2xl font-black text-rose-500 tabular-nums">{{ $users->filter(fn($u) => $u['status'] === 'nonaktif')->count() }}</p>
                    <p class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400">Nonaktif</p>
                </div>
                <div class="p-3 bg-rose-100 text-rose-500 rounded-xl shadow-sm group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-4 py-3 text-left text-[9px] font-black uppercase tracking-[0.15em] text-slate-400">Anggota</th>
                        <th class="px-4 py-3 text-left text-[9px] font-black uppercase tracking-[0.15em] text-slate-400">Kode</th>
                        <th class="px-4 py-3 text-left text-[9px] font-black uppercase tracking-[0.15em] text-slate-400">Email</th>
                        <th class="px-4 py-3 text-center text-[9px] font-black uppercase tracking-[0.15em] text-slate-400">Status</th>
                        <th class="px-4 py-3 text-center text-[9px] font-black uppercase tracking-[0.15em] text-slate-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <template x-for="(user, index) in users" :key="user.id">
                        <tr class="group hover:bg-blue-50/30 transition-all duration-300">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center font-black text-slate-600 text-xs shrink-0 group-hover:from-blue-600 group-hover:to-blue-700 group-hover:text-white transition-all duration-300 shadow-sm" x-text="user.name.charAt(0).toUpperCase()"></div>
                                    <p class="text-sm font-bold text-slate-800" x-text="user.name"></p>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-[10px] font-semibold text-slate-500" x-text="user.member_code || '-'"></span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-[10px] font-semibold text-slate-500" x-text="user.email"></span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[9px] font-bold rounded-xl"
                                    :class="user.status == 'aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200'">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="user.status == 'aktif' ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                                    <span x-text="user.status"></span>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button @click="editUser(index)" class="p-1.5 text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-600 hover:text-white transition-all active:scale-90" title="Edit">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button @click="toggleStatus(index)" class="p-1.5 rounded-xl transition-all active:scale-90"
                                        :class="user.status == 'aktif' ? 'text-amber-600 bg-amber-50 hover:bg-amber-600 hover:text-white' : 'text-emerald-600 bg-emerald-50 hover:bg-emerald-600 hover:text-white'"
                                        :title="user.status == 'aktif' ? 'Nonaktifkan' : 'Aktifkan'">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    </button>
                                    <button @click="deleteUser(index)" class="p-1.5 text-rose-600 bg-rose-50 rounded-xl hover:bg-rose-600 hover:text-white transition-all active:scale-90" title="Hapus">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="users.length === 0">
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="text-xs font-bold text-slate-400">Belum ada anggota terdaftar</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL FORM ANGGOTA --}}
    <div id="formModal" class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300 hidden">
        <div class="bg-white w-full max-w-sm rounded-[3rem] shadow-2xl border border-slate-100 relative overflow-hidden transition-all duration-500 scale-95 translate-y-10">
            <div class="absolute top-0 right-0 w-28 h-28 bg-blue-50 rounded-bl-full -z-0"></div>

            <div class="relative z-10">
                <div class="px-6 py-4 border-b border-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-slate-800" x-text="formMode"></h3>
                            <p class="text-[8px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Data anggota koperasi</p>
                        </div>
                    </div>
                    <button onclick="closeFormModal()" class="w-7 h-7 flex items-center justify-center rounded-xl text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="px-6 py-4 space-y-3.5">
                    <div class="space-y-1">
                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Nama Lengkap</label>
                        <input x-model="form.name" type="text"
                               class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-3.5 py-2.5 text-xs font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-0 outline-none transition-all"
                               placeholder="Nama lengkap anggota">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Alamat Email</label>
                        <input x-model="form.email" type="email"
                               class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-3.5 py-2.5 text-xs font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-0 outline-none transition-all"
                               placeholder="email@koperasi.com">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Kata Sandi</label>
                        <input type="password" x-model="form.password"
                               class="w-full bg-slate-50 border-2 border-transparent rounded-2xl px-3.5 py-2.5 text-xs font-bold text-slate-700 placeholder:text-slate-300 focus:bg-white focus:border-blue-500 focus:ring-0 outline-none transition-all"
                               placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;">
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-slate-50 flex items-center gap-3">
                    <button onclick="closeFormModal()"
                            class="flex-1 py-2.5 bg-white border-2 border-slate-200 text-slate-600 font-bold rounded-2xl hover:bg-slate-50 transition text-[10px] uppercase tracking-wider">
                        Batal
                    </button>
                    <button @click="saveUser"
                            class="flex-[2] py-2.5 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all active:scale-95 text-[10px] uppercase tracking-wider shadow-lg shadow-blue-500/20">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openFormModal() {
    const modal = document.getElementById('formModal');
    const content = modal.querySelector('div:first-child');
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
        content.classList.remove('scale-95', 'translate-y-10');
        content.classList.add('scale-100', 'translate-y-0');
    });
}

function closeFormModal() {
    const modal = document.getElementById('formModal');
    const content = modal.querySelector('div:first-child');
    content.classList.remove('scale-100', 'translate-y-0');
    content.classList.add('scale-95', 'translate-y-10');
    setTimeout(() => modal.classList.add('hidden'), 300);
}

document.addEventListener('click', function(event) {
    const modal = document.getElementById('formModal');
    if (!modal.classList.contains('hidden') && event.target === modal) {
        closeFormModal();
    }
});

document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('formModal');
    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeFormModal();
    }
});
</script>

<style>
    [x-cloak] { display: none !important; }
    @keyframes fade-in { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }
</style>

<script>
function anggotaManager() {
    return {
        users: @json($users->items()),
        form: { name: '', email: '', password: '' },
        formMode: 'Tambah Anggota',
        editIndex: null,
        formModal: false,

        openForm() {
            this.formMode = 'Tambah Anggota'
            this.form = { name: '', email: '', password: '' }
            this.editIndex = null
            openFormModal()
        },

        async saveUser() {
            const formData = new FormData();
            formData.append('name', this.form.name);
            formData.append('email', this.form.email);
            formData.append('password', this.form.password);
            formData.append('_token', '{{ csrf_token() }}');

            if (this.editIndex !== null) {
                formData.append('_method', 'PUT');
                await fetch('/admin/pengguna/' + this.users[this.editIndex].id, { method: 'POST', body: formData });
            } else {
                await fetch('/admin/pengguna', { method: 'POST', body: formData });
            }

            await this.refreshData();
            closeFormModal()
        },

        editUser(index) {
            this.formMode = 'Edit Anggota'
            this.form = { name: this.users[index].name, email: this.users[index].email, password: '' }
            this.editIndex = index
            openFormModal()
        },

        async toggleStatus(index) {
            const formData = new FormData();
            formData.append('_method', 'PATCH');
            formData.append('_token', '{{ csrf_token() }}');
            await fetch('/admin/pengguna/' + this.users[index].id + '/status', { method: 'POST', body: formData });
            await this.refreshData();
        },

        async deleteUser(index) {
            if (confirm('Hapus akun ' + this.users[index].name + ' secara permanen?')) {
                const formData = new FormData();
                formData.append('_method', 'DELETE');
                formData.append('_token', '{{ csrf_token() }}');
                await fetch('/admin/pengguna/' + this.users[index].id, { method: 'POST', body: formData });
                await this.refreshData();
            }
        },

        async refreshData() {
            const res = await fetch('/admin/pengguna/data');
            const data = await res.json();
            this.users = data.users;
        }
    }
}
</script>

@endsection
