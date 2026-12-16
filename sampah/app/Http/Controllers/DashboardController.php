<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Warga;
use App\Models\IuranWarga;
use App\Models\Periode;
use App\Models\Rt;

class DashboardController extends Controller
{
    public function index()
    {
        $periodeAktif = Periode::aktif();

        $stats = [
            'total_warga'     => Warga::where('status', 'aktif')->count(),
            'total_rt'        => Rt::where('is_active', true)->count(),
            'sudah_bayar'     => 0,
            'belum_bayar'     => 0,
            'total_terkumpul' => 0,
        ];

        if ($periodeAktif) {
            $stats['sudah_bayar']     = IuranWarga::where('periode_id', $periodeAktif->id)->where('status', 'sudah_bayar')->count();
            $stats['belum_bayar']     = IuranWarga::where('periode_id', $periodeAktif->id)->where('status', 'belum_bayar')->count();
            $stats['total_terkumpul'] = IuranWarga::where('periode_id', $periodeAktif->id)->where('status', 'sudah_bayar')->sum('nominal');
        }

        // Chart data: 6 bulan terakhir
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date   = now()->subMonths($i);
            $label  = Periode::namaBulan((int)$date->format('m')) . ' ' . $date->format('Y');
            $periode = Periode::where('bulan', $date->format('m'))->where('tahun', $date->format('Y'))->first();
            $total  = $periode ? IuranWarga::where('periode_id', $periode->id)->where('status', 'sudah_bayar')->sum('nominal') : 0;
            $chartData[] = ['label' => $label, 'total' => $total];
        }

        // Rekap per RT bulan ini
        $rekapPerRt = [];
        if ($periodeAktif) {
            $rekapPerRt = Rt::with(['rw'])->where('is_active', true)->get()->map(function($rt) use ($periodeAktif) {
                $totalWarga   = Warga::where('rt_id', $rt->id)->where('status', 'aktif')->count();
                $sudahBayar   = IuranWarga::where('rt_id', $rt->id)->where('periode_id', $periodeAktif->id)->where('status', 'sudah_bayar')->count();
                $totalNominal = IuranWarga::where('rt_id', $rt->id)->where('periode_id', $periodeAktif->id)->where('status', 'sudah_bayar')->sum('nominal');
                return [
                    'nama'         => $rt->nama_rt . '/' . ($rt->rw->nama_rw ?? '-'),
                    'total_warga'  => $totalWarga,
                    'sudah_bayar'  => $sudahBayar,
                    'belum_bayar'  => $totalWarga - $sudahBayar,
                    'total_nominal'=> $totalNominal,
                    'persen'       => $totalWarga > 0 ? round(($sudahBayar / $totalWarga) * 100) : 0,
                ];
            });
        }

        return view('dashboard', compact('stats', 'periodeAktif', 'chartData', 'rekapPerRt'));
    }
}
