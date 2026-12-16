<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rw extends Model
{
    protected $table = 'rws';
    protected $fillable = ['nama_rw', 'ketua_nama', 'no_hp', 'keterangan', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function rts()
    {
        return $this->hasMany(Rt::class, 'rw_id');
    }

    public function warga()
    {
        return $this->hasManyThrough(Warga::class, Rt::class);
    }
}
