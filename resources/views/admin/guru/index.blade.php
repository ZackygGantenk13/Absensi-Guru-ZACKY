@extends('layouts.app')

@php $header = 'Daftar Guru'; @endphp

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-end gap-4 mb-6">
    <a href="{{ route('admin.guru.create') }}"
       class="inline-flex items-center px-5 py-3 bg-gray-900 border border-transparent rounded-lg font-semibold text-base text-white uppercase tracking-wide hover:bg-black active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150 shadow-md hover:shadow-lg">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Guru
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-900 text-white">
                <tr class="divide-x divide-gray-700">
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Nama Lengkap</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">NIP</th>
                    <th class="px-6 py-4 text-center text-sm font-bold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($gurus as $g)
                <tr class="hover:bg-gray-50 transition-colors duration-150 divide-x divide-gray-200">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-lg font-semibold text-gray-900">{{ $g->user->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-base text-gray-600">{{ $g->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-base leading-tight rounded-full bg-gray-100 text-gray-800">
                            {{ $g->nip ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex justify-center space-x-3">
                            <!-- Detail -->
                            <a href="{{ route('admin.guru.show', $g) }}"
                               class="p-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-150"
                               title="Lihat Detail">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            <!-- Edit -->
                            <a href="{{ route('admin.guru.edit', $g) }}"
                               class="p-2 text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors duration-150"
                               title="Edit Data">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <!-- Delete -->
                            <form action="{{ route('admin.guru.destroy', $g) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data guru ini? Data yang dihapus tidak dapat dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="p-2 text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors duration-150"
                                        title="Hapus Data">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">Tidak Ada Data Guru</h3>
                            <p class="text-gray-500 max-w-md text-center">
                                Belum ada data guru yang tersedia. Silakan tambahkan guru baru.
                            </p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($gurus->hasPages())
    <div class="mt-8">
        {{ $gurus->links('vendor.pagination.tailwind') }}
    </div>
@endif

@endsection
