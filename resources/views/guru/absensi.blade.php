@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="rounded-lg bg-white p-6 shadow">
        <h1 class="text-xl font-semibold mb-2">Absensi</h1>
        <p class="text-sm text-gray-600 mb-4">
            Zona: {{ $zona ? "{$zona->latitude}, {$zona->longitude} (radius {$zona->radius}m)" : 'Belum diatur' }}
        </p>

        <div class="grid grid-cols-1 gap-4">
            <form id="formMasuk" method="POST" action="{{ route('absensi.masuk') }}">
                @csrf
                <input type="hidden" name="latitude" id="latMasuk">
                <input type="hidden" name="longitude" id="lonMasuk">
                <button type="button" id="btnMasuk" class="w-full py-4 text-lg rounded-lg bg-green-600 text-white hover:bg-green-700">
                    Absen Masuk
                </button>
            </form>
            <form id="formPulang" method="POST" action="{{ route('absensi.pulang') }}">
                @csrf
                <input type="hidden" name="latitude" id="latPulang">
                <input type="hidden" name="longitude" id="lonPulang">
                <button type="button" id="btnPulang" class="w-full py-4 text-lg rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Absen Pulang
                </button>
            </form>
        </div>
        <p class="text-xs text-gray-500 mt-4">Izinkan akses lokasi untuk melakukan absensi.</p>
    </div>
</div>

<script>
document.getElementById('btnMasuk').addEventListener('click', async () => {
    if (!navigator.geolocation) {
        alert('Geolocation tidak didukung');
        return;
    }
    navigator.geolocation.getCurrentPosition((pos) => {
        document.getElementById('latMasuk').value = pos.coords.latitude;
        document.getElementById('lonMasuk').value = pos.coords.longitude;
        document.getElementById('formMasuk').submit();
    }, () => alert('Gagal mendapatkan lokasi'), { enableHighAccuracy: true, timeout: 5000 });
});

document.getElementById('btnPulang').addEventListener('click', async () => {
    if (!navigator.geolocation) {
        alert('Geolocation tidak didukung');
        return;
    }
    navigator.geolocation.getCurrentPosition((pos) => {
        document.getElementById('latPulang').value = pos.coords.latitude;
        document.getElementById('lonPulang').value = pos.coords.longitude;
        document.getElementById('formPulang').submit();
    }, () => alert('Gagal mendapatkan lokasi'), { enableHighAccuracy: true, timeout: 5000 });
});
</script>
@endsection

