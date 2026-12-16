<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\KategoriTarif;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== KATEGORI TARIF (Sesuai Perkades Psl 22-23) ====================
        $kategori = [
            ['nama_kategori' => 'Rumah Tangga',               'tarif' => 'Rp 5.000 - Rp 20.000', 'keterangan' => 'Retribusi per rumah (Pasal 22)'],
            ['nama_kategori' => 'Industri / Pabrik',          'tarif' => 'Rp 100.000',           'keterangan' => 'Pasal 23 ayat 1'],
            ['nama_kategori' => 'Rumah Makan / Warung / Café','tarif' => 'Rp 15.000 - Rp 50.000', 'keterangan' => 'Pasal 23 ayat 2a'],
            ['nama_kategori' => 'Gedung Pertemuan / GOR',     'tarif' => 'Rp 30.000',           'keterangan' => 'Pasal 23 ayat 2b'],
            ['nama_kategori' => 'Tempat Kost',                'tarif' => 'Rp 10.000 - Rp 50.000', 'keterangan' => 'Pasal 23 ayat 2c'],
            ['nama_kategori' => 'Salon / Penjahit / Laundry', 'tarif' => 'Rp 20.000 - Rp 50.000', 'keterangan' => 'Pasal 23 ayat 2d'],
            ['nama_kategori' => 'Asuransi / Perbankan',       'tarif' => 'Rp 30.000 - Rp 50.000', 'keterangan' => 'Pasal 23 ayat 2e'],
            ['nama_kategori' => 'Bengkel / SPBU / Cuci Mobil','tarif' => 'Rp 20.000',           'keterangan' => 'Pasal 23 ayat 2f'],
            ['nama_kategori' => 'Dokter / Pengacara / Praktek','tarif' => 'Rp 25.000',           'keterangan' => 'Pasal 23 ayat 2g'],
            ['nama_kategori' => 'Toko / Kios / Perkantoran',  'tarif' => 'Rp 30.000 - Rp 50.000', 'keterangan' => 'Pasal 23 ayat 3a'],
            ['nama_kategori' => 'Pasar Modern / Mini Market', 'tarif' => 'Rp 30.000',           'keterangan' => 'Pasal 23 ayat 3b'],
            ['nama_kategori' => 'Lembaga Pendidikan / Pondok','tarif' => 'Rp 15.000',           'keterangan' => 'Pasal 23 ayat 4a'],
            ['nama_kategori' => 'Kursus / Bimbel',            'tarif' => 'Rp 25.000',           'keterangan' => 'Pasal 23 ayat 4b'],
        ];

        foreach ($kategori as $k) {
            KategoriTarif::updateOrCreate(
                ['nama_kategori' => $k['nama_kategori']],
                array_merge($k, ['is_active' => true])
            );
        }

        // ==================== USERS ====================
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin',
                'email' => 'admin@sampah.desa',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // ==================== SEED DATA RT/RW & SENSUS ====================
        $this->call([
            OfficialRtRwSeeder::class,
            SensusRtSeeder::class,
        ]);
    }
}
