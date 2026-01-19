<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\ZonaAbsensi;
use App\Exports\UserAbsensiExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AbsensiController extends Controller
{
    public function index()
    {
        $zona = ZonaAbsensi::first();
        return view('guru.absensi', compact('zona'));
    }

    public function riwayat(Request $request)
    {
        $user = $request->user();

        $query = Absensi::where('user_id', $user->id)->orderByDesc('tanggal');

        if ($request->filled('from')) {
            $query->whereDate('tanggal', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('tanggal', '<=', $request->input('to'));
        }

        $absensis = $query->paginate(20)->withQueryString();

        return view('guru.riwayat', [
            'absensis' => $absensis,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ]);
    }

    public function exportRiwayatExcel(Request $request)
    {
        $user = $request->user();

        $query = Absensi::where('user_id', $user->id)->orderByDesc('tanggal');

        if ($request->filled('from')) {
            $query->whereDate('tanggal', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('tanggal', '<=', $request->input('to'));
        }

        $rows = $query->get();

        return Excel::download(new UserAbsensiExport($rows), 'riwayat-absensi.xlsx');
    }

    public function exportRiwayatPdf(Request $request)
    {
        $user = $request->user();

        $query = Absensi::where('user_id', $user->id)->orderByDesc('tanggal');

        if ($request->filled('from')) {
            $query->whereDate('tanggal', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('tanggal', '<=', $request->input('to'));
        }

        $rows = $query->get();

        $pdf = Pdf::loadView('guru.riwayat_pdf', [
            'absensis' => $rows,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ]);

        return $pdf->download('riwayat-absensi.pdf');
    }

    public function absenMasuk(Request $request)
    {
        $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $user = $request->user();
        $zona = ZonaAbsensi::first();
        if (!$zona) {
            return back()->withErrors(['msg' => 'Zona belum diatur admin']);
        }

        $now = Carbon::now();
        $tanggal = $now->toDateString();
        $jamNow = $now->format('H:i:s');

        if ($jamNow < $zona->jam_masuk_mulai) {
            return back()->withErrors(['msg' => 'Belum memasuki waktu absensi']);
        }

        $distance = $this->haversineDistance(
            $zona->latitude,
            $zona->longitude,
            $request->float('latitude'),
            $request->float('longitude')
        );

        if ($distance > $zona->radius) {
            return back()->withErrors(['msg' => 'Anda berada di luar zona absensi']);
        }

        $absen = Absensi::firstOrCreate(
            ['user_id' => $user->id, 'tanggal' => $tanggal],
            ['status_masuk' => null]
        );

        if ($absen->jam_masuk) {
            return back()->withErrors(['msg' => 'Absensi masuk sudah dilakukan']);
        }

        $absen->jam_masuk = $jamNow;
        $absen->latitude_masuk = $request->float('latitude');
        $absen->longitude_masuk = $request->float('longitude');
        $absen->status_masuk = ($jamNow > $zona->jam_masuk_selesai) ? 'terlambat' : 'hadir';
        $absen->save();

        return back()->with('success', 'Absensi masuk berhasil');
    }

    public function absenPulang(Request $request)
    {
        $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $user = $request->user();
        $zona = ZonaAbsensi::first();
        if (!$zona) {
            return back()->withErrors(['msg' => 'Zona belum diatur admin']);
        }

        $now = Carbon::now();
        $tanggal = $now->toDateString();
        $jamNow = $now->format('H:i:s');

        if ($jamNow < $zona->jam_pulang_mulai) {
            return back()->withErrors(['msg' => 'Belum memasuki waktu absensi']);
        }

        $absen = Absensi::where('user_id', $user->id)->whereDate('tanggal', $tanggal)->first();
        if (!$absen || !$absen->jam_masuk) {
            return back()->withErrors(['msg' => 'Absensi pulang hanya setelah absen masuk']);
        }
        if ($absen->jam_pulang) {
            return back()->withErrors(['msg' => 'Absensi pulang sudah dilakukan']);
        }

        $distance = $this->haversineDistance(
            $zona->latitude,
            $zona->longitude,
            $request->float('latitude'),
            $request->float('longitude')
        );
        if ($distance > $zona->radius) {
            return back()->withErrors(['msg' => 'Anda berada di luar zona absensi']);
        }

        $absen->jam_pulang = $jamNow;
        $absen->latitude_pulang = $request->float('latitude');
        $absen->longitude_pulang = $request->float('longitude');
        $absen->save();

        return back()->with('success', 'Absensi pulang berhasil');
    }

    private function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
