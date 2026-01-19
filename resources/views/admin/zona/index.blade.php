@extends('layouts.app')

@php $header = 'Pengaturan Zona & Waktu Absensi'; @endphp

@section('content')
<div class="w-full">
    <form method="POST" action="{{ route('admin.zona.store') }}" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
        @csrf

        <div class="p-6 lg:p-10 grid grid-cols-1 xl:grid-cols-12 gap-10 xl:gap-16">

            <!-- Left Column: Lokasi (Takes 5/12 on large screens) -->
            <div class="xl:col-span-5 space-y-8">
                <div class="flex items-center gap-5 pb-6 border-b border-gray-100">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 shrink-0 shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Lokasi Absensi</h3>
                        <p class="text-base text-gray-500 leading-relaxed mt-1">Tentukan titik koordinat pusat sekolah.</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Latitude</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-400 font-mono text-sm font-medium">Lat</span>
                            </div>
                            <input name="latitude" type="text" class="pl-14 w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 transition-all py-3.5 text-base shadow-sm" required value="{{ old('latitude', $zona->latitude ?? '') }}" placeholder="-6.175392">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Longitude</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-400 font-mono text-sm font-medium">Lng</span>
                            </div>
                            <input name="longitude" type="text" class="pl-14 w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 transition-all py-3.5 text-base shadow-sm" required value="{{ old('longitude', $zona->longitude ?? '') }}" placeholder="106.827153">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Radius Toleransi</label>
                        <div class="relative">
                            <input name="radius" type="number" class="w-full rounded-xl border-gray-300 focus:border-gray-900 focus:ring-gray-900 transition-all pr-20 py-3.5 text-base shadow-sm" required value="{{ old('radius', $zona->radius ?? 100) }}">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm font-bold bg-gray-100 px-2.5 py-1 rounded-md">Meter</span>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 mt-3 flex items-start gap-2 leading-snug">
                            <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Jarak maksimal guru dari titik pusat agar bisa melakukan absensi.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Waktu (Takes 7/12 on large screens) -->
            <div class="xl:col-span-7 space-y-8 xl:border-l xl:border-gray-100 xl:pl-16">
                <div class="flex items-center gap-5 pb-6 border-b border-gray-100">
                    <div class="w-14 h-14 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-600 shrink-0 shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Jam Operasional</h3>
                        <p class="text-base text-gray-500 leading-relaxed mt-1">Atur rentang waktu absensi masuk dan pulang.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Masuk -->
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 hover:border-green-400 hover:shadow-md transition-all duration-300 group">
                        <h4 class="font-bold text-gray-900 mb-6 flex items-center gap-3 text-lg">
                            <span class="flex h-4 w-4 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-green-500"></span>
                            </span>
                            Absen Masuk
                        </h4>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mulai</label>
                                <input name="jam_masuk_mulai" type="time" class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 transition-all py-3 text-lg font-medium text-gray-900 bg-white shadow-sm" required value="{{ old('jam_masuk_mulai', $zona->jam_masuk_mulai ?? '06:00') }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Batas Akhir</label>
                                <input name="jam_masuk_selesai" type="time" class="w-full rounded-xl border-gray-300 focus:border-green-500 focus:ring-green-500 transition-all py-3 text-lg font-medium text-gray-900 bg-white shadow-sm" required value="{{ old('jam_masuk_selesai', $zona->jam_masuk_selesai ?? '08:00') }}">
                                <p class="text-xs text-red-500 mt-2 font-medium flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    Lewat jam ini dianggap terlambat
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Pulang -->
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200 hover:border-red-400 hover:shadow-md transition-all duration-300 group">
                        <h4 class="font-bold text-gray-900 mb-6 flex items-center gap-3 text-lg">
                            <span class="flex h-4 w-4 relative">
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500"></span>
                            </span>
                            Absen Pulang
                        </h4>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mulai</label>
                                <input name="jam_pulang_mulai" type="time" class="w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500 transition-all py-3 text-lg font-medium text-gray-900 bg-white shadow-sm" required value="{{ old('jam_pulang_mulai', $zona->jam_pulang_mulai ?? '16:00') }}">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Selesai</label>
                                <input name="jam_pulang_selesai" type="time" class="w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500 transition-all py-3 text-lg font-medium text-gray-900 bg-white shadow-sm" required value="{{ old('jam_pulang_selesai', $zona->jam_pulang_selesai ?? '18:00') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 px-8 py-6 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Pastikan zona dan waktu sudah sesuai sebelum menyimpan.</span>
            </div>
            <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-4 bg-gray-900 border border-transparent rounded-xl font-bold text-white text-base uppercase tracking-wide hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
