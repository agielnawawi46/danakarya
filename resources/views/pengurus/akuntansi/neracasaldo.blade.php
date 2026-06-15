@php
    $title = 'Neraca Saldo';
@endphp
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Neraca Saldo</h1>
        <p class="text-gray-500 mt-1">Ringkasan saldo seluruh akun</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Neraca Saldo</h2>
            <form method="GET" class="flex items-center gap-3">
                <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="rounded-xl border-gray-300 bg-gray-50 px-4 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition text-xs">Tampilkan</button>
            </form>
        </div>
        <div class="p-8">
            @if(count($data) > 0)
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 font-semibold text-xs uppercase tracking-wider">
                            <th class="pb-3 pr-4">Kode</th>
                            <th class="pb-3 pr-4">Nama Akun</th>
                            <th class="pb-3 pr-4 text-right">Debit</th>
                            <th class="pb-3 pr-4 text-right">Kredit</th>
                            <th class="pb-3 pr-4 text-right">Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($data as $item)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-gray-600">{{ $item['coa']->code }}</td>
                                <td class="py-3 pr-4 font-medium text-gray-900">{{ $item['coa']->name }}</td>
                                <td class="py-3 pr-4 text-right font-mono text-red-600">{{ $item['debit'] > 0 ? 'Rp '.number_format($item['debit'], 0, ',', '.') : '-' }}</td>
                                <td class="py-3 pr-4 text-right font-mono text-green-600">{{ $item['kredit'] > 0 ? 'Rp '.number_format($item['kredit'], 0, ',', '.') : '-' }}</td>
                                <td class="py-3 pr-4 text-right font-mono font-semibold text-gray-900">Rp {{ number_format($item['saldo'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-gray-200">
                        <tr class="font-bold text-gray-900">
                            <td class="pt-4 pr-4" colspan="2">TOTAL</td>
                            <td class="pt-4 pr-4 text-right text-red-600">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                            <td class="pt-4 pr-4 text-right text-green-600">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
                            <td class="pt-4 pr-4"></td>
                        </tr>
                    </tfoot>
                </table>
            @else
                <p class="text-center text-gray-400 py-8">Belum ada data jurnal. Silakan input jurnal terlebih dahulu.</p>
            @endif
        </div>
    </div>
</div>
@endsection