<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Guru | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex items-center justify-center p-6 selection:bg-gray-200">

    <div class="fixed inset-0 z-0 opacity-[0.05] pointer-events-none"
         style="background-image: linear-gradient(#000 1.5px, transparent 1.5px), linear-gradient(90deg, #000 1.5px, transparent 1.5px); background-size: 40px 40px;"></div>

    <div
        x-data="{ loaded: false, loading: false }"
        x-init="setTimeout(() => loaded = true, 50)"
        :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
        class="relative z-10 w-full max-w-sm transition-all duration-700 ease-out"
    >
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <div class="h-1.5 bg-black w-full"></div>

            <div class="p-8">
                <header class="mb-10 text-center">
                    <div class="inline-flex items-center justify-center w-14 h-14 bg-gray-50 border border-gray-200 rounded-full mb-4">
                        <svg class="w-7 h-7 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4" />
                        </svg>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight">Presensi Guru</h1>
                    <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest">Sistem Absensi Guru</p>
                </header>

                <form method="POST" action="{{ route('login') }}" @submit="loading = true" class="space-y-5">
                    @csrf

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-semibold uppercase tracking-wider text-gray-500 ml-1">NIP / Email</label>
                        <input
                            type="email"
                            name="email"
                            required
                            value="{{ old('email') }}"
                            class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-lg outline-none focus:border-black focus:bg-white transition-all duration-200 text-sm placeholder:text-gray-400"
                            placeholder="nama@sekolah.sch.id"
                        >
                    </div>

                    <div class="space-y-1.5" x-data="{ show: false }">
                        <div class="flex justify-between items-center ml-1">
                            <label class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Kata Sandi</label>

                        </div>
                        <div class="relative">
                            <input
                                :type="show ? 'text' : 'password'"
                                name="password"
                                required
                                class="w-full bg-gray-50 border border-gray-200 px-4 py-3 rounded-lg outline-none focus:border-black focus:bg-white transition-all duration-200 text-sm placeholder:text-gray-400"
                                placeholder="••••••••"
                            >
                            <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!show"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="show" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.06m0 0L6 10.125M6 10.125l-2.325-2.325m2.325 2.325l-2.325 2.325m0 0L6 10.125m0 0l2.325 2.325M17.94 17.94l-2.121-2.121m0 0L17.94 13.7m-2.121 2.121l2.121 2.121m0 0l-2.121-2.121M12 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L12 5z"/></svg>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center space-x-2.5 cursor-pointer group w-fit">
                        <div class="relative">
                            <input type="checkbox" name="remember" class="hidden peer">
                            <div class="w-4 h-4 border border-gray-300 rounded peer-checked:bg-black peer-checked:border-black transition-all"></div>
                            <svg class="w-3 h-3 text-white absolute top-0.5 left-0.5 opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-xs text-gray-500 group-hover:text-gray-800 transition-colors">Ingat sesi saya</span>
                    </label>

                    @if($errors->any())
                    <div class="p-3 bg-gray-50 border border-gray-200 text-gray-600 text-xs rounded-lg flex items-center space-x-2">
                        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                    @endif

                    <button
                        type="submit"
                        :disabled="loading"
                        class="w-full bg-black hover:bg-gray-800 text-white font-semibold py-3.5 rounded-lg text-sm transition-all duration-300 flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <template x-if="!loading">
                            <span>Masuk</span>
                        </template>
                        <template x-if="loading">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                    </button>
                </form>
            </div>
        </div>

        <footer class="mt-8 text-center space-y-4">
            <p class="text-[10px] text-gray-400 uppercase tracking-[0.2em]">
                &copy; 2026 Absensi Sekolah • Terverifikasi Aman
            </p>
        </footer>
    </div>

</body>
</html>
