<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensusRt extends Model
{
    protected $table = 'sensus_rt';

    protected $fillable = [
        'rw',
        'rt',
        'rumah',
        'warung',
        'toko',
        'kos',
        'klinik',
        'perusahaan',
        'sekolah',
        'kontrakan',
        'lain_lain'
    ];

    /**
     * Mendapatkan rincian objek tarikan beserta estimasi nominal tarif per RT
     */
    public function getRincianTarikanAttribute(): array
    {
        $items = [];
        $tarifMap = [
            'Rumah'       => 10000,
            'Warung'      => 15000,
            'Toko'        => 20000,
            'Kos'         => 10000, // per kos / kamar
            'Klinik'      => 25000,
            'Perusahaan'  => 50000,
            'Sekolah'     => 15000,
            'Kontrakan'   => 10000,
            'Lain-lain'   => 15000,
        ];

        // 1. Rumah
        if ($this->rumah > 0) {
            $subtotal = $this->rumah * $tarifMap['Rumah'];
            $items[] = [
                'nama' => 'Rumah',
                'jumlah' => $this->rumah,
                'satuan' => 'unit',
                'tarif' => $tarifMap['Rumah'],
                'subtotal' => $subtotal,
                'label' => "Rumah x {$this->rumah}"
            ];
        }

        // Helper parser angka dari string (cth: "5", "2 kos, 8 kamar" -> extract count or description)
        $parseNum = function ($val, $defaultTarif = 10000, $namaObjek = '') {
            if (empty($val) || $val === '0') return null;

            if (is_numeric($val)) {
                $count = (int)$val;
                if ($count <= 0) return null;
                return [
                    'nama' => $namaObjek,
                    'jumlah' => $count,
                    'tarif' => $defaultTarif,
                    'subtotal' => $count * $defaultTarif,
                    'label' => "{$namaObjek} x {$count}"
                ];
            }

            // Jika berbentuk deskripsi teks (misal: "2 kos, 8 kamar", "2 ruko", "warung besar 2, warung kecil 3")
            // Coba ambil angka pertama dalam string
            preg_match('/(\d+)/', $val, $matches);
            $count = isset($matches[1]) ? (int)$matches[1] : 1;
            $subtotal = $count * $defaultTarif;

            return [
                'nama' => $namaObjek,
                'jumlah' => $count,
                'tarif' => $defaultTarif,
                'subtotal' => $subtotal,
                'label' => "{$namaObjek} ({$val})"
            ];
        };

        // 2. Kos
        if ($itemKos = $parseNum($this->kos, $tarifMap['Kos'], 'Kos')) {
            $items[] = $itemKos;
        }

        // 3. Warung
        if ($itemWarung = $parseNum($this->warung, $tarifMap['Warung'], 'Warung')) {
            $items[] = $itemWarung;
        }

        // 4. Toko / Peracangan
        if ($itemToko = $parseNum($this->toko, $tarifMap['Toko'], 'Toko/Peracangan')) {
            $items[] = $itemToko;
        }

        // 5. Klinik
        if ($itemKlinik = $parseNum($this->klinik, $tarifMap['Klinik'], 'Klinik')) {
            $items[] = $itemKlinik;
        }

        // 6. Perusahaan
        if ($itemPerusahaan = $parseNum($this->perusahaan, $tarifMap['Perusahaan'], 'Perusahaan')) {
            $items[] = $itemPerusahaan;
        }

        // 7. Sekolah
        if ($itemSekolah = $parseNum($this->sekolah, $tarifMap['Sekolah'], 'Sekolah')) {
            $items[] = $itemSekolah;
        }

        // 8. Kontrakan
        if ($itemKontrakan = $parseNum($this->kontrakan, $tarifMap['Kontrakan'], 'Kontrakan')) {
            $items[] = $itemKontrakan;
        }

        // 9. Lain-lain
        if (!empty($this->lain_lain)) {
            if ($itemLain = $parseNum($this->lain_lain, $tarifMap['Lain-lain'], 'Lain-lain')) {
                $items[] = $itemLain;
            }
        }

        return $items;
    }

    public function getTotalNominalAttribute(): int
    {
        $total = 0;
        foreach ($this->rincian_tarikan as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    public function getKetuaRtNamaAttribute(): string
    {
        $rtStr = 'RT ' . sprintf('%02d', (int)$this->rt);
        $rwStr = 'RW ' . sprintf('%02d', (int)$this->rw);
        
        $rtRecord = Rt::whereHas('rw', function($q) use ($rwStr) {
            $q->where('nama_rw', $rwStr);
        })->where('nama_rt', $rtStr)->first();

        return $rtRecord?->ketua_nama ?? '';
    }

    public function getKetuaRtNoHpAttribute(): ?string
    {
        $rtStr = 'RT ' . sprintf('%02d', (int)$this->rt);
        $rwStr = 'RW ' . sprintf('%02d', (int)$this->rw);
        
        $rtRecord = Rt::whereHas('rw', function($q) use ($rwStr) {
            $q->where('nama_rw', $rwStr);
        })->where('nama_rt', $rtStr)->first();

        return $rtRecord?->no_hp;
    }
}

