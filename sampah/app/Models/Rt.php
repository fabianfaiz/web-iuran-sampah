<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rt extends Model
{
    protected $table = 'rts';
    protected $fillable = ['rw_id', 'nama_rt', 'ketua_nama', 'no_hp', 'keterangan', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function rw()
    {
        return $this->belongsTo(Rw::class, 'rw_id');
    }

    public function warga()
    {
        return $this->hasMany(Warga::class, 'rt_id');
    }

    public function iuranWarga()
    {
        return $this->hasMany(IuranWarga::class, 'rt_id');
    }

    public function getNamaLengkapAttribute(): string
    {
        return $this->nama_rt . ' / ' . ($this->rw->nama_rw ?? '-');
    }
}
