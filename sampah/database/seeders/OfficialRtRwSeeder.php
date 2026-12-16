<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Rw;
use App\Models\Rt;
use App\Models\Warga;
use App\Models\IuranWarga;

class OfficialRtRwSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to safely update RW and RT records
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        IuranWarga::truncate();
        Warga::truncate();
        Rt::truncate();
        Rw::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Data RW resmi Desa Balongbesuk dari file Excel
        $dataRw = [
            '1' => ['nama' => 'RW 01', 'ketua' => 'MOCHAMMAD HADI PRAYITNO', 'no_hp' => '0857-3532-0868'],
            '2' => ['nama' => 'RW 02', 'ketua' => 'BAMBANG EDI SANTOSA',    'no_hp' => '0857-9449-1709'],
            '3' => ['nama' => 'RW 03', 'ketua' => 'ASTIKO TRI UTOMO',       'no_hp' => '+62 857-9119-9007'],
            '4' => ['nama' => 'RW 04', 'ketua' => 'DJUMADI',                'no_hp' => '+62 812-1711-9977'],
            '5' => ['nama' => 'RW 05', 'ketua' => 'JOKO SUCIPTO',           'no_hp' => '+62 858-5698-1916'],
            '6' => ['nama' => 'RW 06', 'ketua' => 'UDJI WARSO',             'no_hp' => '0857-0677-8279'],
            '7' => ['nama' => 'RW 07', 'ketua' => 'JAYA HARTONO',           'no_hp' => '+62 822-4474-5985'],
            '8' => ['nama' => 'RW 08', 'ketua' => 'SAKRONI',                'no_hp' => '+62 858-9535-5117'],
        ];

        $rwModels = [];
        foreach ($dataRw as $num => $info) {
            $rwModels[$num] = Rw::updateOrCreate(
                ['nama_rw' => $info['nama']],
                [
                    'ketua_nama' => $info['ketua'],
                    'no_hp'      => $info['no_hp'],
                    'keterangan' => 'Resmi Desa Balongbesuk',
                    'is_active'  => true,
                ]
            );
        }

        // Data RT resmi Desa Balongbesuk dari file Excel
        $dataRt = [
            // RW 01
            ['rw' => '1', 'rt' => 'RT 01', 'ketua' => 'SUDADI',           'no_hp' => null],
            ['rw' => '1', 'rt' => 'RT 02', 'ketua' => 'SUTRIMAN',          'no_hp' => null],
            ['rw' => '1', 'rt' => 'RT 03', 'ketua' => 'TUGAS SETYA BUDI', 'no_hp' => null],
            ['rw' => '1', 'rt' => 'RT 04', 'ketua' => 'HERI S.',           'no_hp' => null],

            // RW 02
            ['rw' => '2', 'rt' => 'RT 01', 'ketua' => 'YULIANTO',           'no_hp' => '+62 813-7544-0853'],
            ['rw' => '2', 'rt' => 'RT 02', 'ketua' => 'ACHMAD EDI SUSANTO', 'no_hp' => '+62 857-3255-1672'],
            ['rw' => '2', 'rt' => 'RT 03', 'ketua' => 'MACHSUN',            'no_hp' => '+62 857-4943-5882'],
            ['rw' => '2', 'rt' => 'RT 04', 'ketua' => 'ISWANTO',            'no_hp' => '+62 855-3696-3164'],

            // RW 03
            ['rw' => '3', 'rt' => 'RT 01', 'ketua' => 'KAMIT',             'no_hp' => '+62 857-4944-5986'],
            ['rw' => '3', 'rt' => 'RT 02', 'ketua' => 'ANWAR',             'no_hp' => '+62 857-4994-8016'],
            ['rw' => '3', 'rt' => 'RT 03', 'ketua' => 'ARIES SUMARKUN',     'no_hp' => '+62 822-2836-8616'],
            ['rw' => '3', 'rt' => 'RT 04', 'ketua' => 'MUH. ARIFIN',        'no_hp' => '0858-5219-3428'],

            // RW 04
            ['rw' => '4', 'rt' => 'RT 01', 'ketua' => 'SUGIANTO',          'no_hp' => '+62 821-3208-7696'],
            ['rw' => '4', 'rt' => 'RT 02', 'ketua' => 'BAMBANG IRAWAN',     'no_hp' => '+62 815-2726-6549'],
            ['rw' => '4', 'rt' => 'RT 03', 'ketua' => 'ABDUL MAJID',        'no_hp' => '+62 858-0725-5468'],
            ['rw' => '4', 'rt' => 'RT 04', 'ketua' => 'CHOIRUL ANWAR',      'no_hp' => null],

            // RW 05
            ['rw' => '5', 'rt' => 'RT 01', 'ketua' => 'LUQMAN HAKIM',       'no_hp' => '+62 822-3452-9374'],
            ['rw' => '5', 'rt' => 'RT 02', 'ketua' => 'EMY INDARTI',        'no_hp' => '0857-3275-9794'],
            ['rw' => '5', 'rt' => 'RT 03', 'ketua' => 'M. MUZAKKI',         'no_hp' => '0858-0279-7907'],

            // RW 06
            ['rw' => '6', 'rt' => 'RT 01', 'ketua' => 'ANWAR WIBISONO',     'no_hp' => '+62 857-3048-6243'],
            ['rw' => '6', 'rt' => 'RT 02', 'ketua' => 'BUDIONO',            'no_hp' => null],
            ['rw' => '6', 'rt' => 'RT 03', 'ketua' => 'WAHYUDI',            'no_hp' => null],

            // RW 07
            ['rw' => '7', 'rt' => 'RT 01', 'ketua' => 'SITI MUNAZILAH',     'no_hp' => '+62 857-4659-0222'],
            ['rw' => '7', 'rt' => 'RT 02', 'ketua' => 'LAMIYO',             'no_hp' => null],
            ['rw' => '7', 'rt' => 'RT 03', 'ketua' => 'FAUZI',              'no_hp' => '+62 857-5570-6013'],
            ['rw' => '7', 'rt' => 'RT 04', 'ketua' => 'WASIS PURWONO HADI', 'no_hp' => '+62 812-3166-5997'],

            // RW 08
            ['rw' => '8', 'rt' => 'RT 01', 'ketua' => 'PRIYO KUSTANTO',     'no_hp' => '+62 856-3517-799'],
            ['rw' => '8', 'rt' => 'RT 02', 'ketua' => 'AMIN MUCHLAS',       'no_hp' => '+62 856-4625-7011'],
            ['rw' => '8', 'rt' => 'RT 03', 'ketua' => 'ZAINURI',            'no_hp' => '+62 821-3247-0808'],
        ];

        foreach ($dataRt as $item) {
            Rt::updateOrCreate(
                [
                    'rw_id'   => $rwModels[$item['rw']]->id,
                    'nama_rt' => $item['rt'],
                ],
                [
                    'ketua_nama' => $item['ketua'],
                    'no_hp'      => $item['no_hp'],
                    'keterangan' => 'Resmi Desa Balongbesuk',
                    'is_active'  => true,
                ]
            );
        }
    }
}
