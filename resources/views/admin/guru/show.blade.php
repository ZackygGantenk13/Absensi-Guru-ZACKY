@extends('layouts.app')

@php $header = 'Detail Absensi: ' . $guru->user->name; @endphp

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-end gap-4 mb-6">
    <a href="{{ route('admin.guru.index') }}"
       class="inline-flex items-center px-5 py-3 bg-gray-900 border border-transparent rounded-lg font-semibold text-base text-white uppercase tracking-wide hover:bg-black active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150 shadow-md hover:shadow-lg">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-900 text-white">
                <tr class="divide-x divide-gray-700">
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Jam Masuk</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Jam Pulang</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Lokasi Masuk</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Lokasi Pulang</th>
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
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-xs text-gray-500 max-w-[150px] truncate" title="{{ $a->latitude_masuk }}, {{ $a->longitude_masuk }}">
                            {{ $a->latitude_masuk }}, {{ $a->longitude_masuk }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-xs text-gray-500 max-w-[150px] truncate" title="{{ $a->latitude_pulang }}, {{ $a->longitude_pulang }}">
                            {{ $a->latitude_pulang ? $a->latitude_pulang . ', ' . $a->longitude_pulang : '-' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $a->status_masuk === 'tepat_waktu' ? 'bg-green-100 text-green-800' : ($a->status_masuk === 'terlambat' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst(str_replace('_', ' ', $a->status_masuk ?? '-')) }}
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
                                Guru ini belum melakukan absensi.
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
