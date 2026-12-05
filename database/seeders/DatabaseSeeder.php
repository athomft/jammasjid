<?php

namespace Database\Seeders;

use App\Models\GeneralSetting;
use App\Models\JadwalImam;
use App\Models\Masjid;
use App\Models\PerwaktuShalat;
use App\Models\ReloadSetting;
use App\Models\User;
use App\Models\WaktuShalatSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['uid' => 'admin'],
            [
                'nama' => 'Admin Masjid',
                'password' => Hash::make('admin'),
                'is_admin' => true,
            ]
        );

        Masjid::create([
            'nama' => 'Masjid Jami\'',
            'alamat' => 'Jl. Contoh No. 123, Kota',
        ]);

        $petugasList = [
            'Adam', 'Idris', 'Nuh', 'Hud', 'Shalih', 'Ibrahim', 'Luth', 'Ismail', 'Ishaq',
            "Ya'qub", 'Yusuf', 'Ayyub', "Syu'aib", 'Musa', 'Harun', 'Zulkifli', 'Daud',
            'Sulaiman', 'Ilyas', 'Ilyasa', 'Yunus', 'Zakariya', 'Yahya', 'Isa', 'Muhammad',
        ];
        foreach ($petugasList as $nama) {
            \App\Models\Petugas::firstOrCreate(['nama' => $nama]);
        }

        $petugasIds = \App\Models\Petugas::pluck('id')->toArray();
        foreach (['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'] as $hari) {
            JadwalImam::updateOrCreate(
                ['hari' => $hari],
                [
                    'subuh' => $petugasIds[array_rand($petugasIds)],
                    'dzuhur' => $petugasIds[array_rand($petugasIds)],
                    'ashar' => $petugasIds[array_rand($petugasIds)],
                    'maghrib' => $petugasIds[array_rand($petugasIds)],
                    'isya' => $petugasIds[array_rand($petugasIds)],
                ]
            );
        }

        $generalSettings = [
            ['nama' => 'Background', 'status' => '1', 'keterangan' => 'Tampilkan background gambar'],
            ['nama' => 'Background Video', 'status' => '0', 'keterangan' => 'Tampilkan background video'],
            ['nama' => 'Teks Berjalan', 'status' => '1', 'keterangan' => 'Tampilkan teks berjalan'],
            ['nama' => 'Jadwal Imam', 'status' => '1', 'keterangan' => 'Tampilkan jadwal imam'],
            ['nama' => 'Jadwal Kajian', 'status' => '1', 'keterangan' => 'Tampilkan jadwal kajian'],
            ['nama' => 'Petugas Jumat', 'status' => '1', 'keterangan' => 'Tampilkan petugas jumat'],
            ['nama' => 'Black Screen', 'status' => '0', 'keterangan' => 'Tampilkan layar hitam'],
        ];

        foreach ($generalSettings as $setting) {
            GeneralSetting::create($setting);
        }

        WaktuShalatSetting::create([
            'timezone' => 'Asia/Jakarta',
            'latitude' => '-6.2088',
            'longitude' => '106.8456',
            'ketinggian_laut' => '0',
            'sudut_fajar' => '20.0',
            'sudut_malam' => '18.0',
            'time_zone' => '7',
            'mazhab' => '1',
            'updated_by' => 1,
        ]);

        $perwaktuSettings = [
            ['nama' => 'Subuh', 'jeda_iqomah' => 10, 'jeda_layar_mati' => 5, 'penyesuaian' => 2],
            ['nama' => 'Dzuhur', 'jeda_iqomah' => 5, 'jeda_layar_mati' => 5, 'penyesuaian' => 2],
            ['nama' => 'Ashar', 'jeda_iqomah' => 5, 'jeda_layar_mati' => 5, 'penyesuaian' => 2],
            ['nama' => 'Maghrib', 'jeda_iqomah' => 5, 'jeda_layar_mati' => 5, 'penyesuaian' => 2],
            ['nama' => 'Isya', 'jeda_iqomah' => 5, 'jeda_layar_mati' => 5, 'penyesuaian' => 2],
            ['nama' => 'Jumat', 'jeda_iqomah' => 5, 'jeda_layar_mati' => 10, 'penyesuaian' => 2],
            ['nama' => 'Hijriah', 'penyesuaian' => 0],
        ];

        foreach ($perwaktuSettings as $setting) {
            PerwaktuShalat::create($setting);
        }

        ReloadSetting::create(['status' => '0']);
    }
}
