<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\IuranWarga;
use App\Models\Periode;
use App\Models\Rt;
use App\Models\SensusRt;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanIuranExport;
use DB;

class LaporanController extends Controller
{
    public function iuran(Request $request)
    {
        $periodeId = $request->periode_id ?? Periode::aktif()?->id;
        $periode   = Periode::find($periodeId);
        $rts       = Rt::with('rw')->where('is_active', true)->get();

        $query = IuranWarga::with(['warga.kategoriTarif', 'warga.rt.rw', 'periode'])
            ->when($periodeId, fn($q) => $q->where('periode_id', $periodeId))
            ->when($request->rt_id, fn($q) => $q->where('rt_id', $request->rt_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status));

        $iuran        = $query->orderBy('rt_id')->paginate(30)->withQueryString();
        $totalNominal = $query->where('status', 'sudah_bayar')->sum('nominal');
        $allPeriode   = Periode::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();

        return view('laporan.iuran', compact('iuran', 'periode', 'periodeId', 'rts', 'allPeriode', 'totalNominal'));
    }

    public function perRt(Request $request)
    {
        $selectedRw = $request->rw;
        $selectedRt = $request->rt;
        $periodes   = Periode::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        $selectedPeriode = $request->periode_id ?? Periode::aktif()?->id;
        $periode    = Periode::find($selectedPeriode);

        // List RW & RT dari sensus
        $listRw = SensusRt::select('rw')->distinct()->orderBy('rw')->pluck('rw');
        $listRt = SensusRt::select('rt')->distinct()->orderBy('rt')->pluck('rt');

        $query = SensusRt::query();
        if ($selectedRw) {
            $query->where('rw', $selectedRw);
        }
        if ($selectedRt) {
            $query->where('rt', $selectedRt);
        }

        $sensusData = $query->get();

        return view('laporan.per-rt', compact(
            'periodes', 'selectedPeriode', 'periode',
            'listRw', 'listRt', 'selectedRw', 'selectedRt', 'sensusData'
        ));
    }

    public function iuranPdf(Request $request)
    {
        $periodeId = $request->periode_id ?? Periode::aktif()?->id;
        $periode   = Periode::find($periodeId);
        $iuran     = IuranWarga::with(['warga.rt.rw', 'warga.kategoriTarif', 'periode'])
            ->when($periodeId, fn($q) => $q->where('periode_id', $periodeId))
            ->when($request->rt_id, fn($q) => $q->where('rt_id', $request->rt_id))
            ->orderBy('rt_id')->get();

        $pdf = Pdf::loadView('laporan.iuran-pdf', compact('iuran', 'periode'))
            ->setPaper('a4', 'landscape');
        return $pdf->download("Laporan_Iuran_{$periode?->label}.pdf");
    }

    public function iuranExcel(Request $request)
    {
        $periodeId = $request->periode_id ?? Periode::aktif()?->id;
        $periode   = Periode::find($periodeId);
        return Excel::download(new LaporanIuranExport($periodeId, $request->rt_id), "Laporan_Iuran_{$periode?->label}.xlsx");
    }

    // ==========================================
    // CETAK NOTA TARIKAN SENSUS PER RT (Sesuai Foto Format Fisik)
    // ==========================================
    public function cetakNotaRtSensus(Request $request)
    {
        $rw = $request->rw;
        $rt = $request->rt;
        $periodeId = $request->periode_id ?? Periode::aktif()?->id;
        $periode   = Periode::find($periodeId);

        $query = SensusRt::query();
        if ($rw) {
            $query->where('rw', $rw);
        }
        if ($rt) {
            $query->where('rt', $rt);
        }

        $itemsSensus = $query->orderBy('rw')->orderBy('rt')->get();

        if ($itemsSensus->isEmpty()) {
            return back()->with('error', 'Data sensus untuk RW/RT yang dipilih tidak ditemukan!');
        }

        return view('laporan.cetak-nota-sensus', compact('itemsSensus', 'periode', 'rw', 'rt'));
    }

    // ==========================================
    // FUNGSI BARU: CETAK NOTA / STRUK REKAP PER RT (DATA IURAN TERBAYAR)
    // ==========================================
    public function cetakNotaRt(Request $request)
    {
        $periodeId = $request->periode_id ?? Periode::aktif()?->id;
        $rtId      = $request->rt_id;

        if (!$rtId) {
            return back()->with('error', 'Silakan pilih RT terlebih dahulu di filter!');
        }

        $periode = Periode::find($periodeId);
        $rtData  = Rt::with('rw')->findOrFail($rtId);

        // Rekap gabungan per kategori berdasarkan IuranWarga yang sudah_bayar
        $rekapData = IuranWarga::join('wargas', 'iuran_wargas.warga_id', '=', 'wargas.id')
            ->join('kategori_tarifs', 'wargas.kategori_tarif_id', '=', 'kategori_tarifs.id')
            ->select(
                'kategori_tarifs.nama_kategori',
                'kategori_tarifs.tarif',
                DB::raw('COUNT(iuran_wargas.id) as total_bangunan'),
                DB::raw('SUM(iuran_wargas.nominal) as total_nominal')
            )
            ->where('iuran_wargas.periode_id', $periodeId)
            ->where('iuran_wargas.rt_id', $rtId)
            ->where('iuran_wargas.status', 'sudah_bayar')
            ->groupBy('kategori_tarifs.id', 'kategori_tarifs.nama_kategori', 'kategori_tarifs.tarif')
            ->get();

        $totalKeseluruhan = $rekapData->sum('total_nominal');

        return view('laporan.cetak-nota-rt', compact('periode', 'rtData', 'rekapData', 'totalKeseluruhan'));
    }

    public function updateSensusRt(Request $request, SensusRt $sensusRt)
    {
        $validated = $request->validate([
            'rumah' => 'required',
            'warung' => 'nullable',
            'toko' => 'nullable',
            'kos' => 'nullable',
            'klinik' => 'nullable',
            'perusahaan' => 'nullable',
            'sekolah' => 'nullable',
            'kontrakan' => 'nullable',
            'lain_lain' => 'nullable',
        ]);

        $sensusRt->update($validated);

        return redirect()->back()->with('success', "Data sensus RT " . sprintf('%02d', (int)$sensusRt->rt) . " / RW " . sprintf('%02d', (int)$sensusRt->rw) . " berhasil diperbarui!");
    }

    public function importSensusRt(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        try {
            $file = $request->file('file_excel');
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            $cleanStr = fn($val, $default = '0') => ($val === null || trim((string)$val) === '') ? $default : trim((string)$val);
            $updated = 0;

            for ($i = 4; $i <= count($rows); $i++) {
                $row = $rows[$i];
                if (empty($row['A']) && empty($row['B']) && empty($row['C'])) {
                    continue;
                }

                $rw = trim((string)$row['B']);
                $rt = trim((string)$row['C']);

                SensusRt::updateOrCreate(
                    ['rw' => $rw, 'rt' => $rt],
                    [
                        'rumah'      => (int)($row['D'] ?? 0),
                        'warung'     => $cleanStr($row['E'] ?? null, '0'),
                        'toko'       => $cleanStr($row['F'] ?? null, '0'),
                        'kos'        => $cleanStr($row['G'] ?? null, '0'),
                        'klinik'     => $cleanStr($row['H'] ?? null, '0'),
                        'perusahaan' => $cleanStr($row['I'] ?? null, '0'),
                        'sekolah'    => $cleanStr($row['J'] ?? null, '0'),
                        'kontrakan'  => $cleanStr($row['K'] ?? null, '0'),
                        'lain_lain'  => $cleanStr($row['L'] ?? null, ''),
                    ]
                );
                $updated++;
            }

            return redirect()->back()->with('success', "Berhasil memperbarui {$updated} data sensus RT dari file Excel!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses file Excel: ' . $e->getMessage());
        }
    }
}