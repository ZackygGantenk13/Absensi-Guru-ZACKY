@extends('layouts.app')

@php $header = 'Riwayat Absensi Saya'; @endphp

@section('content')
<div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 mb-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <form method="GET" action="{{ route('guru.riwayat') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end flex-1">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $from }}" class="block w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $to }}" class="block w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900 text-sm">
            </div>
            <div class="flex gap-3">
                <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-semibold hover:bg-black transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Filter
                </button>
                <a href="{{ route('guru.riwayat') }}" class="inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset
                </a>
            </div>
        </form>
        <div class="flex gap-3">
            <a href="{{ route('guru.riwayat.excel', ['from' => $from, 'to' => $to]) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Excel
            </a>
            <a href="{{ route('guru.riwayat.pdf', ['from' => $from, 'to' => $to]) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11h6m-6 4h6"/>
                </svg>
                PDF
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-900 text-white">
                <tr class="divide-x divide-gray-700">
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Jam Masuk</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Jam Pulang</th>
                    <th class="px-6 py-4 text-center text-sm font-bold uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($absensis as $a)
                <tr class="hover:bg-gray-50 transition-colors duration-150 divide-x divide-gray-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-900">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-700">{{ $a->jam_masuk }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-700">{{ $a->jam_pulang ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $a->status_masuk === 'hadir' ? 'bg-green-100 text-green-800' : ($a->status_masuk === 'terlambat' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ $a->status_masuk ? ucfirst($a->status_masuk) : 'Belum Absen' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">Belum Ada Data Absensi</h3>
                            <p class="text-gray-500 max-w-md text-center">
                                Data absensi Anda akan tampil di sini setelah melakukan absensi pada periode yang dipilih.
                            </p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($absensis->hasPages())
    <div class="mt-8">
        {{ $absensis->links('vendor.pagination.tailwind') }}
    </div>
@endif
@endsection
