<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IuranWarga extends Model
{
    protected $table = 'iuran_warga';
    protected $fillable = [
        'warga_id', 'periode_id', 'rt_id', 'dicatat_oleh', 'nominal',
        'tanggal_bayar', 'status', 'metode_bayar', 'no_kwitansi', 'keterangan'
    ];
    protected $casts = ['tanggal_bayar' => 'date'];

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function rt()
    {
        return $this->belongsTo(Rt::class, 'rt_id');
    }

    public function pencatat()
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'sudah_bayar' => '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Lunas</span>',
            'belum_bayar' => '<span class="badge bg-danger"><i class="fas fa-times me-1"></i>Belum Bayar</span>',
            'dispensasi'  => '<span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Dispensasi</span>',
            default       => '<span class="badge bg-secondary">-</span>',
        };
    }

    // Generate no kwitansi
    public static function generateNoKwitansi(int $rtId, int $periodeId): string
    {
        $count = self::where('rt_id', $rtId)->where('periode_id', $periodeId)->count() + 1;
        return sprintf('KWT/%04d/%d/%04d', $rtId, $periodeId, $count);
    }
}
