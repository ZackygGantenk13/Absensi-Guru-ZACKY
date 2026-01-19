@extends('layouts.app')

@php $header = 'Dashboard Admin'; @endphp

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="rounded-lg bg-white p-4 shadow border border-gray-100">
        <div class="text-sm text-gray-500 font-medium">Belum Absen</div>
        <div class="text-3xl font-bold text-gray-800">{{ $rekap['belum_absen'] }}</div>
    </div>
    <div class="rounded-lg bg-white p-4 shadow border-l-4 border-green-500">
        <div class="text-sm text-gray-500 font-medium">Hadir Tepat Waktu</div>
        <div class="text-3xl font-bold text-green-700">{{ $rekap['hadir'] }}</div>
    </div>
    <div class="rounded-lg bg-white p-4 shadow border-l-4 border-yellow-500">
        <div class="text-sm text-gray-500 font-medium">Terlambat</div>
        <div class="text-3xl font-bold text-yellow-700">{{ $rekap['terlambat'] }}</div>
    </div>
    <div class="rounded-lg bg-white p-4 shadow border-l-4 border-blue-500">
        <div class="text-sm text-gray-500 font-medium">Sudah Pulang</div>
        <div class="text-3xl font-bold text-blue-700">{{ $rekap['pulang'] }}</div>
    </div>
</div>

<div class="rounded-lg bg-white shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-800">Status Absensi Hari Ini</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <th class="px-6 py-3">Nama Guru</th>
                    <th class="px-6 py-3">NIP</th>
                    <th class="px-6 py-3">Jam Masuk</th>
                    <th class="px-6 py-3">Jam Pulang</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($statusGuru as $s)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $s['nama'] }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $s['nip'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $s['jam_masuk'] ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $s['jam_pulang'] ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($s['status'] == 'Hadir')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Hadir</span>
                        @elseif($s['status'] == 'Terlambat')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Terlambat</span>
                        @elseif($s['status'] == 'Sudah Pulang')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Pulang</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Belum Absen</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada data guru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
