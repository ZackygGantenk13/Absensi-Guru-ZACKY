<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Guru;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $gurus = Guru::with('user')->get();
        $absensis = Absensi::whereDate('tanggal', $today)->get()->keyBy('user_id');

        $rekap = [
            'belum_absen' => 0,
            'hadir' => 0,
            'terlambat' => 0,
            'pulang' => 0,
        ];

        $statusGuru = [];
        foreach ($gurus as $guru) {
            $absen = $absensis->get($guru->user_id);
            $status = 'Belum Absen';
            if ($absen) {
                if ($absen->jam_pulang) {
                    $status = 'Pulang';
                    $rekap['pulang']++;
                } elseif ($absen->status_masuk === 'hadir') {
                    $status = 'Hadir';
                    $rekap['hadir']++;
                } elseif ($absen->status_masuk === 'terlambat') {
                    $status = 'Terlambat';
                    $rekap['terlambat']++;
                }
            } else {
                $rekap['belum_absen']++;
            }
            $statusGuru[] = [
                'nama' => $guru->user->name,
                'nip' => $guru->nip,
                'status' => $status,
            ];
        }

        return view('admin.dashboard', compact('rekap', 'statusGuru'));
    }
}

