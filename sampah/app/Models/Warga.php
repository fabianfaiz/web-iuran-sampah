<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warga extends Model
{
    use SoftDeletes;

    protected $table = 'warga';
    protected $fillable = [
        'rt_id', 'kategori_tarif_id', 'nik', 'nama_kepala_keluarga',
        'alamat', 'no_kk', 'no_hp', 'tarif_bulanan', 'status', 'keterangan'
    ];

    public function rt()
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    public function kategoriTarif()
    {
        return $this->belongsTo(KategoriTarif::class, 'kategori_tarif_id');
    }

    public function iuranWarga()
    {
        return $this->hasMany(IuranWarga::class, 'warga_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'aktif'    => '<span class="badge bg-success">Aktif</span>',
            'nonaktif' => '<span class="badge bg-secondary">Non-Aktif</span>',
            'pindah'   => '<span class="badge bg-warning">Pindah</span>',
            default    => '<span class="badge bg-light">-</span>',
        };
    }
}
