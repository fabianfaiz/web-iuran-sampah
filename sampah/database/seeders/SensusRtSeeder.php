<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SensusRt;

class SensusRtSeeder extends Seeder
{
    public function run(): void
    {
        SensusRt::truncate();

        $data = [
            ['rw' => '1', 'rt' => '1', 'rumah' => 30, 'warung' => '0', 'toko' => '3', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '1', 'lain_lain' => ''],
            ['rw' => '1', 'rt' => '2', 'rumah' => 50, 'warung' => '0', 'toko' => '2', 'kos' => '0', 'klinik' => '1', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '1', 'rt' => '3', 'rumah' => 39, 'warung' => '0', 'toko' => '6', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '1', 'lain_lain' => ''],
            ['rw' => '1', 'rt' => '4', 'rumah' => 30, 'warung' => '0', 'toko' => '6', 'kos' => '2 kos, 8 kamar', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '5', 'lain_lain' => ''],
            ['rw' => '2', 'rt' => '1', 'rumah' => 58, 'warung' => '1', 'toko' => '2', 'kos' => '1 kos 3 kamar', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '4', 'lain_lain' => ''],
            ['rw' => '2', 'rt' => '2', 'rumah' => 35, 'warung' => '3', 'toko' => '2', 'kos' => '1 kos 4 kamar', 'klinik' => '1', 'perusahaan' => '4', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '2', 'rt' => '3', 'rumah' => 51, 'warung' => '2', 'toko' => '2', 'kos' => '1 kos 10 kamar', 'klinik' => '0', 'perusahaan' => '4', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => 'depo galon dan elpiji 1'],
            ['rw' => '2', 'rt' => '4', 'rumah' => 41, 'warung' => '5', 'toko' => '4', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '3', 'rt' => '1', 'rumah' => 51, 'warung' => '0', 'toko' => '3', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '1', 'sekolah' => '0', 'kontrakan' => '2', 'lain_lain' => ''],
            ['rw' => '3', 'rt' => '2', 'rumah' => 45, 'warung' => '0', 'toko' => '0', 'kos' => '2', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '2', 'lain_lain' => ''],
            ['rw' => '3', 'rt' => '3', 'rumah' => 47, 'warung' => '1', 'toko' => '5', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '2', 'lain_lain' => ''],
            ['rw' => '3', 'rt' => '4', 'rumah' => 76, 'warung' => '0', 'toko' => '2 ruko', 'kos' => '2 kosan, 16 kamar', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '2', 'lain_lain' => ''],
            ['rw' => '4', 'rt' => '1', 'rumah' => 45, 'warung' => '4', 'toko' => '1', 'kos' => '1', 'klinik' => '1', 'perusahaan' => '1', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '4', 'rt' => '2', 'rumah' => 25, 'warung' => '2', 'toko' => '2', 'kos' => '5', 'klinik' => '0', 'perusahaan' => '2', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '4', 'rt' => '3', 'rumah' => 34, 'warung' => '5', 'toko' => '3', 'kos' => '2', 'klinik' => '0', 'perusahaan' => '1', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '4', 'rt' => '4', 'rumah' => 36, 'warung' => '3', 'toko' => '2', 'kos' => '2', 'klinik' => '0', 'perusahaan' => '2', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '5', 'rt' => '1', 'rumah' => 66, 'warung' => '0', 'toko' => '6', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '1', 'sekolah' => '3', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '5', 'rt' => '2', 'rumah' => 50, 'warung' => '5', 'toko' => '5', 'kos' => '2', 'klinik' => '0', 'perusahaan' => '1', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '5', 'rt' => '3', 'rumah' => 85, 'warung' => '5', 'toko' => '10', 'kos' => 'kos 1, 2 kamar', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '2', 'lain_lain' => ''],
            ['rw' => '6', 'rt' => '1', 'rumah' => 35, 'warung' => '5', 'toko' => '1', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => 'perumahan 6 penduduk'],
            ['rw' => '6', 'rt' => '2', 'rumah' => 34, 'warung' => '7', 'toko' => '2', 'kos' => '1', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '1', 'kontrakan' => '1 kontrakan kosong', 'lain_lain' => ''],
            ['rw' => '6', 'rt' => '3', 'rumah' => 35, 'warung' => '3', 'toko' => '0', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '7', 'rt' => '1', 'rumah' => 40, 'warung' => '2', 'toko' => '4', 'kos' => '3', 'klinik' => '0', 'perusahaan' => '4', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '7', 'rt' => '2', 'rumah' => 63, 'warung' => '6', 'toko' => '0', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => 'umkm 5'],
            ['rw' => '7', 'rt' => '3', 'rumah' => 50, 'warung' => '1', 'toko' => '6', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '7', 'rt' => '4', 'rumah' => 12, 'warung' => '1', 'toko' => '4', 'kos' => 'kosan 1 3 kamar', 'klinik' => '0', 'perusahaan' => '6', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '8', 'rt' => '1', 'rumah' => 82, 'warung' => 'warung besar 2, warung kecil 3', 'toko' => 'toko besar 3, kios 8', 'kos' => 'kos 3, 32 kamar', 'klinik' => '0', 'perusahaan' => '2', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => ''],
            ['rw' => '8', 'rt' => '2', 'rumah' => 35, 'warung' => '3', 'toko' => '7', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '1', 'sekolah' => '0', 'kontrakan' => '0', 'lain_lain' => 'tpq 1, apotek 1'],
            ['rw' => '8', 'rt' => '3', 'rumah' => 25, 'warung' => '3', 'toko' => '3', 'kos' => '0', 'klinik' => '0', 'perusahaan' => '0', 'sekolah' => '1', 'kontrakan' => '0', 'lain_lain' => ''],
        ];

        foreach ($data as $item) {
            SensusRt::create($item);
        }
    }
}
