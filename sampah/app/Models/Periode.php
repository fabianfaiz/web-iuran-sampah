<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $table = 'periode';
    protected $fillable = ['bulan', 'tahun', 'label', 'tanggal_mulai', 'tanggal_selesai', 'status'];
    protected $casts = ['tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    public function iuranWarga()
    {
        return $this->hasMany(IuranWarga::class, 'periode_id');
    }

    public function rekapRt()
    {
        return $this->hasMany(RekapRt::class, 'periode_id');
    }

    public function setoranPetugas()
    {
        return $this->hasMany(SetoranPetugas::class, 'periode_id');
    }

    public static function aktif(): ?self
    {
        return self::where('status', 'aktif')->latest()->first();
    }

    public static function namaBulan(int $bulan): string
    {
        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $bulanNames[$bulan] ?? '';
    }
}
