<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriTarif extends Model
{
    protected $table = 'kategori_tarif';
    protected $fillable = [
        'nama_kategori', 'tarif', 'keterangan', 'is_active'
    ];
    protected $casts = ['is_active' => 'boolean'];

    public function warga()
    {
        return $this->hasMany(Warga::class, 'kategori_tarif_id');
    }
}
