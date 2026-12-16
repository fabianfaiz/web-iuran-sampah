<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $periode = Periode::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->paginate(24);
        return view('periode.index', compact('periode'));
    }

    public function create() { return view('periode.form'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020|max:2099',
        ]);

        if (Periode::where('bulan', $validated['bulan'])->where('tahun', $validated['tahun'])->exists()) {
            return back()->with('error', 'Periode untuk bulan dan tahun tersebut sudah ada.')->withInput();
        }

        $date = Carbon::create($validated['tahun'], $validated['bulan'], 1);
        Periode::create([
            'bulan'           => $validated['bulan'],
            'tahun'           => $validated['tahun'],
            'label'           => Periode::namaBulan($validated['bulan']) . ' ' . $validated['tahun'],
            'tanggal_mulai'   => $date->startOfMonth()->toDateString(),
            'tanggal_selesai' => $date->endOfMonth()->toDateString(),
            'status'          => 'aktif',
        ]);

        return redirect()->route('admin.periode.index')->with('success', 'Periode berhasil ditambahkan.');
    }

    public function tutup(Periode $periode)
    {
        $periode->update(['status' => 'tutup']);
        return back()->with('success', "Periode {$periode->label} berhasil ditutup.");
    }

    public function aktifkan(Periode $periode)
    {
        $periode->update(['status' => 'aktif']);
        return back()->with('success', "Periode {$periode->label} diaktifkan kembali.");
    }

    public function destroy(Periode $periode)
    {
        // Hapus data iuran warga yang terikat pada periode ini
        $periode->iuranWarga()->delete();
        $periode->delete();
        
        return back()->with('success', "Periode {$periode->label} berhasil dihapus.");
    }
}

