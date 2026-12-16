<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\IuranWarga;
use App\Models\Warga;
use App\Models\Periode;
use App\Models\Rt;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class IuranController extends Controller
{
    public function index()
    {
        $periode = Periode::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        $periodeAktif = Periode::aktif();

        // Summary per periode (desa-wide)
        $summary = $periode->map(function($p) {
            $totalWarga  = IuranWarga::where('periode_id', $p->id)->count();
            $sudahBayar  = IuranWarga::where('periode_id', $p->id)->where('status', 'sudah_bayar')->count();
            $totalNominal= IuranWarga::where('periode_id', $p->id)->where('status', 'sudah_bayar')->sum('nominal');
            return ['periode' => $p, 'total' => $totalWarga, 'bayar' => $sudahBayar, 'nominal' => $totalNominal];
        });

        return view('input-iuran.index', compact('periode', 'periodeAktif', 'summary'));
    }

    public function show(Request $request, Periode $periode)
    {
        $rts = Rt::with('rw')->where('is_active', true)->get();
        $selectedRtId = $request->rt_id;

        // Auto-create iuran records for all active warga in the selected RT (or all RTs if not selected) if they don't exist
        $wargaQuery = Warga::where('status', 'aktif');
        if ($selectedRtId) {
            $wargaQuery->where('rt_id', $selectedRtId);
        }
        $wargaAktif = $wargaQuery->get();

        foreach ($wargaAktif as $w) {
            IuranWarga::firstOrCreate(
                ['warga_id' => $w->id, 'periode_id' => $periode->id],
                [
                    'rt_id'    => $w->rt_id,
                    'nominal'  => $w->tarif_bulanan,
                    'status'   => 'belum_bayar',
                    'metode_bayar' => 'tunai',
                ]
            );
        }

        // Get iuran list with filters
        $query = IuranWarga::with(['warga.kategoriTarif', 'warga.rt.rw'])
            ->where('periode_id', $periode->id);

        if ($selectedRtId) {
            $query->where('rt_id', $selectedRtId);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->whereHas('warga', function($q) use ($cari) {
                $q->where('nama_kepala_keluarga', 'like', "%{$cari}%");
            });
        }

        $iuranList = $query->orderBy('status')->orderBy('rt_id')->paginate(30)->withQueryString();

        // Calculate summary for display
        $statsQuery = IuranWarga::where('periode_id', $periode->id);
        if ($selectedRtId) {
            $statsQuery->where('rt_id', $selectedRtId);
        }
        $totalBayar   = $statsQuery->clone()->where('status', 'sudah_bayar')->sum('nominal');
        $jumlahBayar  = $statsQuery->clone()->where('status', 'sudah_bayar')->count();
        $jumlahBelum  = $statsQuery->clone()->where('status', 'belum_bayar')->count();

        return view('input-iuran.show', compact('periode', 'rts', 'selectedRtId', 'iuranList', 'totalBayar', 'jumlahBayar', 'jumlahBelum'));
    }

    public function bayar(Request $request, IuranWarga $iuran)
    {
        $validated = $request->validate([
            'nominal'      => 'required|integer|min:1000',
            'tanggal_bayar'=> 'required|date',
            'metode_bayar' => 'required|in:tunai,transfer',
            'keterangan'   => 'nullable|string|max:200',
        ]);

        $noKwitansi = IuranWarga::generateNoKwitansi($iuran->rt_id, $iuran->periode_id);

        $iuran->update([
            'status'        => 'sudah_bayar',
            'nominal'       => $validated['nominal'],
            'tanggal_bayar' => $validated['tanggal_bayar'],
            'metode_bayar'  => $validated['metode_bayar'],
            'keterangan'    => $validated['keterangan'] ?? null,
            'dicatat_oleh'  => auth()->id(),
            'no_kwitansi'   => $noKwitansi,
        ]);

        return back()->with('success', "Pembayaran {$iuran->warga->nama_kepala_keluarga} berhasil dicatat. No. Kwitansi: {$noKwitansi}");
    }

    public function batalBayar(IuranWarga $iuran)
    {
        $iuran->update([
            'status'        => 'belum_bayar',
            'tanggal_bayar' => null,
            'no_kwitansi'   => null,
            'dicatat_oleh'  => null,
        ]);

        return back()->with('success', 'Status pembayaran berhasil dibatalkan.');
    }

    public function kwitansi(IuranWarga $iuran)
    {
        abort_if($iuran->status !== 'sudah_bayar', 404, 'Belum ada pembayaran.');

        $iuran->load(['warga.rt.rw', 'warga.kategoriTarif', 'periode', 'pencatat']);

        $pdf = Pdf::loadView('input-iuran.kwitansi-pdf', compact('iuran'))
            ->setPaper([0, 0, 595, 280], 'portrait');
        $safeNoKwitansi = str_replace('/', '_', $iuran->no_kwitansi);
        return $pdf->stream("Kwitansi_{$safeNoKwitansi}.pdf");
    }
}
