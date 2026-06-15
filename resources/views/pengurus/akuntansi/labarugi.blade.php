@php
    $title = 'Laporan Laba Rugi';
@endphp
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Laporan Laba Rugi</h1>
        <p class="text-gray-500 mt-1">Laporan pendapatan dan biaya</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-6">
        <div class="px-8 py-5 border-b border-gray-100">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date', date('Y-01-01')) }}" class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date', date('Y-m-d')) }}" class="w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition shadow-sm text-sm">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-8 py-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-green-700">Pendapatan</h2>
            </div>
            <div class="p-8">
                @if(count($data['pendapatan']) > 0)
                    @foreach($data['pendapatan'] as $item)
                        <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                            <span class="text-sm text-gray-700">{{ $item['coa']->name }}</span>
                            <span class="text-sm font-semibold text-green-600">Rp {{ number_format($item['saldo'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between py-4 mt-2 border-t-2 border-gray-200">
                        <span class="text-sm font-bold text-gray-900">Total Pendapatan</span>
                        <span class="text-lg font-bold text-green-600">Rp {{ number_format($data['total_pendapatan'], 0, ',', '.') }}</span>
                    </div>
                @else
                    <p class="text-center text-gray-400 py-6">Belum ada data pendapatan.</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-8 py-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-red-700">Biaya</h2>
            </div>
            <div class="p-8">
                @if(count($data['biaya']) > 0)
                    @foreach($data['biaya'] as $item)
                        <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                            <span class="text-sm text-gray-700">{{ $item['coa']->name }}</span>
                            <span class="text-sm font-semibold text-red-600">Rp {{ number_format($item['saldo'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between py-4 mt-2 border-t-2 border-gray-200">
                        <span class="text-sm font-bold text-gray-900">Total Biaya</span>
                        <span class="text-lg font-bold text-red-600">Rp {{ number_format($data['total_biaya'], 0, ',', '.') }}</span>
                    </div>
                @else
                    <p class="text-center text-gray-400 py-6">Belum ada data biaya.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border-2 border-blue-200 shadow-sm mt-8">
        <div class="px-8 py-6 flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-900">Laba / Rugi Bersih</h3>
                <p class="text-sm text-gray-500">Periode {{ request('start_date', date('Y-01-01')) }} - {{ request('end_date', date('Y-m-d')) }}</p>
            </div>
            <span class="text-3xl font-black {{ $data['laba_bersih'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                Rp {{ number_format(abs($data['laba_bersih']), 0, ',', '.') }}
                <span class="text-lg font-bold ml-1">{{ $data['laba_bersih'] >= 0 ? '(Laba)' : '(Rugi)' }}</span>
            </span>
        </div>
    </div>
</div>
@endsection