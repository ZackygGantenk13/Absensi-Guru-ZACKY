@extends('layouts.app')

@php $header = 'Riwayat Absensi Guru'; @endphp

@section('content')
<div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200 mb-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <form method="GET" action="{{ route('admin.absensi.riwayat') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end flex-1">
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
                    </svg>
                    Filter
                </button>
                <a href="{{ route('admin.absensi.riwayat') }}" class="inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
        <div class="flex gap-3">
            <a href="{{ route('admin.absensi.riwayat.excel', ['from' => $from, 'to' => $to]) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16l4 4 4-4m-4-4v8M4 4h16v4H4z"/>
                </svg>
                Excel
            </a>
            <a href="{{ route('admin.absensi.riwayat.pdf', ['from' => $from, 'to' => $to]) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 2h9l5 5v13a2 2 0 01-2 2H6a2 2 0 01-2-2V4a2 2 0 012-2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v6h6"/>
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
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">NIP</th>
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
                        <div class="text-sm text-gray-900">{{ $a->user?->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-700">{{ $a->user?->guru?->nip ?? '-' }}</div>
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
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">Belum Ada Data Absensi</h3>
                            <p class="text-gray-500 max-w-md text-center">
                                Riwayat absensi guru akan tampil di sini setelah ada data.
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
