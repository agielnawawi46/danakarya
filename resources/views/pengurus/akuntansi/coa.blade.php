@php
    $title = 'Chart of Accounts';
@endphp
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Chart of Accounts</h1>
            <p class="text-gray-500 mt-1">Kelola akun akuntansi</p>
        </div>
        <button onclick="showCreateModal()" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition shadow-sm text-sm">+ Tambah Akun</button>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">{{ session('error') }}</div>
    @endif

    @foreach(['aset' => 'Aset', 'kewajiban' => 'Kewajiban', 'modal' => 'Modal', 'pendapatan' => 'Pendapatan', 'biaya' => 'Biaya'] as $typeKey => $typeLabel)
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-6">
            <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">{{ $typeLabel }}</h2>
                <span class="text-xs text-gray-400">{{ ($coaList[$typeKey] ?? collect())->count() }} akun</span>
            </div>
            <div class="p-8">
                @if(isset($coaList[$typeKey]) && $coaList[$typeKey]->count() > 0)
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 font-semibold text-xs uppercase tracking-wider">
                                <th class="pb-3 pr-4">Kode</th>
                                <th class="pb-3 pr-4">Nama Akun</th>
                                <th class="pb-3 pr-4">Normal Balance</th>
                                <th class="pb-3 pr-4">Status</th>
                                <th class="pb-3 pr-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($coaList[$typeKey] as $coa)
                                <tr>
                                    <td class="py-3 pr-4 font-mono text-gray-600">{{ $coa->code }}</td>
                                    <td class="py-3 pr-4 font-medium text-gray-900">{{ $coa->name }}</td>
                                    <td class="py-3 pr-4"><span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-600 rounded">{{ $coa->normal_balance }}</span></td>
                                    <td class="py-3 pr-4">
                                        <span class="px-2 py-1 text-xs font-semibold {{ $coa->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} rounded-full">
                                            {{ $coa->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3 pr-4">
                                        <div class="flex gap-2">
                                            <button onclick="showEditModal({{ $coa->id }}, '{{ $coa->code }}', '{{ $coa->name }}', '{{ $coa->type }}', '{{ $coa->normal_balance }}', '{{ $coa->description }}', {{ $coa->is_active ? 'true' : 'false' }})" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">Edit</button>
                                            @if($coa->journal_entries_count == 0)
                                                <form method="POST" action="{{ route('pengurus.akuntansi.coa.destroy', $coa) }}" onsubmit="return confirm('Hapus akun ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-semibold">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-center text-gray-400 py-6">Belum ada akun {{ $typeLabel }}.</p>
                @endif
            </div>
        </div>
    @endforeach
</div>

{{-- Create Modal --}}
<div id="createModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-lg w-full mx-4 shadow-2xl">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Tambah Akun Baru</h3>
        <form method="POST" action="{{ route('pengurus.akuntansi.coa.store') }}">
            @csrf
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Akun</label>
                    <input type="text" name="code" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500" placeholder="1-1000">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                    <select name="type" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @foreach($types as $t)
                            <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Akun</label>
                <input type="text" name="name" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Kas Koperasi">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Normal Balance</label>
                    <select name="normal_balance" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @foreach($normalBalances as $nb)
                            <option value="{{ $nb }}">{{ ucfirst($nb) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (opsional)</label>
                <textarea name="description" rows="2" class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeModal('createModal')" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition text-sm">Batal</button>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-lg w-full mx-4 shadow-2xl">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Edit Akun</h3>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Akun</label>
                    <input type="text" name="code" id="editCode" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                    <select name="type" id="editType" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @foreach($types as $t)
                            <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Akun</label>
                <input type="text" name="name" id="editName" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Normal Balance</label>
                    <select name="normal_balance" id="editBalance" required class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                        @foreach($normalBalances as $nb)
                            <option value="{{ $nb }}">{{ ucfirst($nb) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="is_active" id="editActive" class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" id="editDesc" rows="2" class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
            </div>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeModal('editModal')" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition text-sm">Batal</button>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function showCreateModal() { document.getElementById('createModal').classList.remove('hidden'); document.getElementById('createModal').classList.add('flex'); }
function showEditModal(id, code, name, type, balance, desc, active) {
    document.getElementById('editForm').action = '/pengurus/akuntansi/coa/' + id;
    document.getElementById('editCode').value = code;
    document.getElementById('editName').value = name;
    document.getElementById('editType').value = type;
    document.getElementById('editBalance').value = balance;
    document.getElementById('editDesc').value = desc;
    document.getElementById('editActive').value = active ? '1' : '0';
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editModal').classList.add('flex');
}
function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.getElementById(id).classList.remove('flex'); }
</script>
@endsection