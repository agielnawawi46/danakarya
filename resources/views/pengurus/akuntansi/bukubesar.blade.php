@php
    $title = 'Buku Besar';
@endphp
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Buku Besar</h1>
        <p class="text-gray-500 mt-1">Lihat mutasi setiap akun secara detail</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-8">
        <div class="p-8">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Akun</label>
                    <select name="coa_id" class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Akun</option>
                        @foreach($coaList as $coa)
                            <option value="{{ $coa->id }}" {{ $selectedCoa?->id == $coa->id ? 'selected' : '' }}>[{{ $coa->code }}] {{ $coa->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition shadow-sm text-sm">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    @if($data)
        @foreach($data as $item)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-6">
                <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">[{{ $item['coa']->code }}] {{ $item['coa']->name }}</h2>
                        <p class="text-xs text-gray-400">{{ ucfirst($item['coa']->type) }} - {{ $item['coa']->normal_balance }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-sm text-gray-500">Saldo Akhir:</span>
                        <span class="text-lg font-bold text-blue-600 ml-2">Rp {{ number_format($item['saldo_akhir'], 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="p-8">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 font-semibold text-xs uppercase tracking-wider">
                                <th class="pb-3 pr-4">Tanggal</th>
                                <th class="pb-3 pr-4">Deskripsi</th>
                                <th class="pb-3 pr-4 text-right">Debit</th>
                                <th class="pb-3 pr-4 text-right">Kredit</th>
                                <th class="pb-3 pr-4 text-right">Saldo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($item['rows'] as $row)
                                <tr>
                                    <td class="py-3 pr-4 text-gray-600">{{ $row['date'] }}</td>
                                    <td class="py-3 pr-4 text-gray-800">{{ $row['description'] }}</td>
                                    <td class="py-3 pr-4 text-right font-mono {{ $row['debit'] > 0 ? 'text-red-600' : 'text-gray-400' }}">{{ $row['debit'] > 0 ? 'Rp '.number_format($row['debit'], 0, ',', '.') : '-' }}</td>
                                    <td class="py-3 pr-4 text-right font-mono {{ $row['kredit'] > 0 ? 'text-green-600' : 'text-gray-400' }}">{{ $row['kredit'] > 0 ? 'Rp '.number_format($row['kredit'], 0, ',', '.') : '-' }}</td>
                                    <td class="py-3 pr-4 text-right font-mono font-semibold text-gray-900">Rp {{ number_format($row['saldo'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @else
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
            <p class="text-gray-400">Pilih akun dan periode untuk menampilkan Buku Besar.</p>
        </div>
    @endif
</div>
@endsection