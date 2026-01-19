<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guru;
use App\Models\ZonaAbsensi;
use App\Models\Absensi;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. Buat Zona Absensi (Contoh: Monas, Jakarta Pusat)
        // Latitude: -6.175392, Longitude: 106.827153
        if (ZonaAbsensi::count() == 0) {
            ZonaAbsensi::create([
                'latitude' => '-6.175392',
                'longitude' => '106.827153',
                'radius' => 500, // 500 meter
                'jam_masuk_mulai' => '06:00:00',
                'jam_masuk_selesai' => '08:00:00', // Lewat dari ini terlambat
                'jam_pulang_mulai' => '16:00:00',
                'jam_pulang_selesai' => '18:00:00',
            ]);
        }

        // 3. Buat Data Guru Dummy
        $gurusData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@sekolah.com',
                'nip' => '198501012010011001',
                'jabatan' => 'Guru Matematika',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 1',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@sekolah.com',
                'nip' => '199002022015022002',
                'jabatan' => 'Guru Bahasa Inggris',
                'no_hp' => '081234567891',
                'alamat' => 'Jl. Sudirman No. 5',
            ],
            [
                'name' => 'Joko Widodo',
                'email' => 'joko@sekolah.com',
                'nip' => '198803032012031003',
                'jabatan' => 'Guru Olahraga',
                'no_hp' => '081234567892',
                'alamat' => 'Jl. Thamrin No. 10',
            ],
        ];

        foreach ($gurusData as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'guru',
                ]
            );

            Guru::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => $data['nip'],
                    'jabatan' => $data['jabatan'],
                    'no_hp' => $data['no_hp'],
                    'alamat' => $data['alamat'],
                ]
            );

            // 4. Buat Riwayat Absensi Dummy (3 Hari Terakhir)
            $this->createAbsensiDummy($user->id);
        }
    }

    private function createAbsensiDummy($userId)
    {
        $today = Carbon::now();
        
        // Hari ini (Hadir Tepat Waktu - Belum Pulang)
        Absensi::firstOrCreate(
            ['user_id' => $userId, 'tanggal' => $today->format('Y-m-d')],
            [
                'jam_masuk' => '07:15:00',
                'jam_pulang' => null,
                'status_masuk' => 'Hadir',
                'latitude_masuk' => '-6.175392',
                'longitude_masuk' => '106.827153',
            ]
        );

        // Kemarin (Hadir Tepat Waktu - Sudah Pulang)
        $yesterday = $today->copy()->subDay();
        if ($yesterday->isWeekday()) {
            Absensi::firstOrCreate(
                ['user_id' => $userId, 'tanggal' => $yesterday->format('Y-m-d')],
                [
                    'jam_masuk' => '07:30:00',
                    'jam_pulang' => '16:05:00',
                    'status_masuk' => 'Hadir',
                    'latitude_masuk' => '-6.175392',
                    'longitude_masuk' => '106.827153',
                    'latitude_pulang' => '-6.175392',
                    'longitude_pulang' => '106.827153',
                ]
            );
        }

        // 2 Hari Lalu (Terlambat)
        $twoDaysAgo = $today->copy()->subDays(2);
        if ($twoDaysAgo->isWeekday()) {
            Absensi::firstOrCreate(
                ['user_id' => $userId, 'tanggal' => $twoDaysAgo->format('Y-m-d')],
                [
                    'jam_masuk' => '08:15:00', // Lewat jam 08:00
                    'jam_pulang' => '16:30:00',
                    'status_masuk' => 'Terlambat',
                    'latitude_masuk' => '-6.175392',
                    'longitude_masuk' => '106.827153',
                    'latitude_pulang' => '-6.175392',
                    'longitude_pulang' => '106.827153',
                ]
            );
        }
    }
}
