<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Warga;
use App\Models\Rt;
use App\Models\Rw;
use App\Models\KategoriTarif;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $query = Warga::with(['rt.rw', 'kategoriTarif']);

        if ($request->filled('rt_id'))     $query->where('rt_id', $request->rt_id);
        if ($request->filled('cari'))      $query->where('nama_kepala_keluarga', 'like', '%'.$request->cari.'%');
        if ($request->filled('kategori'))  $query->where('kategori_tarif_id', $request->kategori);

        $warga    = $query->orderBy('nama_kepala_keluarga')->paginate(20)->withQueryString();
        $rts      = Rt::with('rw')->where('is_active', true)->get();
        $kategori = KategoriTarif::where('is_active', true)->get();

        return view('data-warga.index', compact('warga', 'rts', 'kategori'));
    }

    public function create()
    {
        $rts      = Rt::with('rw')->where('is_active', true)->get();
        $kategori = KategoriTarif::where('is_active', true)->get();
        return view('data-warga.form', compact('rts', 'kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rt_id'               => 'required|exists:rts,id',
            'kategori_tarif_id'   => 'required|exists:kategori_tarif,id',
            'nama_kepala_keluarga'=> 'required|string|max:100',
            'alamat'              => 'nullable|string|max:200',
            'no_hp'               => 'nullable|string|max:20',
            'tarif_bulanan'       => 'required|integer|min:0',
            'keterangan'          => 'nullable|string',
        ]);

        $validated['status'] = 'aktif';

        Warga::create($validated);
        return redirect()->route('admin.warga.index')->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function edit(Warga $warga)
    {
        $rts      = Rt::with('rw')->where('is_active', true)->get();
        $kategori = KategoriTarif::where('is_active', true)->get();
        return view('data-warga.form', compact('warga', 'rts', 'kategori'));
    }

    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'rt_id'               => 'required|exists:rts,id',
            'kategori_tarif_id'   => 'required|exists:kategori_tarif,id',
            'nama_kepala_keluarga'=> 'required|string|max:100',
            'alamat'              => 'nullable|string|max:200',
            'no_hp'               => 'nullable|string|max:20',
            'tarif_bulanan'       => 'required|integer|min:0',
            'keterangan'          => 'nullable|string',
        ]);

        $warga->update($validated);
        return redirect()->route('admin.warga.index')->with('success', 'Data warga berhasil diperbarui.');
    }

    public function destroy(Warga $warga)
    {
        \Illuminate\Support\Facades\DB::transaction(function() use ($warga) {
            $warga->iuranWarga()->delete();
            $warga->forceDelete();
        });
        return redirect()->route('admin.warga.index')->with('success', 'Data warga berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $file = $request->file('file');
            $data = Excel::toArray([], $file);

            if (empty($data) || empty($data[0])) {
                return back()->with('error', 'File Excel kosong.');
            }

            $rows = $data[0];
            $headerIndex = -1;
            foreach ($rows as $index => $row) {
                if (in_array('NAMA', $row) || in_array('Nama', $row)) {
                    $headerIndex = $index;
                    break;
                }
            }

            if ($headerIndex === -1) {
                return back()->with('error', 'Format file tidak sesuai. Kolom "NAMA" tidak ditemukan.');
            }

            $headers = array_map(function($h) {
                return $h !== null ? strtoupper(trim($h)) : '';
            }, $rows[$headerIndex]);

            $colNama = array_search('NAMA', $headers);
            $colRt = array_search('RT', $headers);
            $colRw = array_search('RW', $headers);
            $colHp = array_search('NO HP', $headers);
            if ($colHp === false) $colHp = array_search('NO. HP', $headers);
            $colAlamat = array_search('ALAMAT RUMAH', $headers);
            if ($colAlamat === false) $colAlamat = array_search('ALAMAT', $headers);

            if ($colNama === false || $colRt === false || $colRw === false) {
                return back()->with('error', 'Format file tidak sesuai. Kolom NAMA, RT, atau RW tidak ditemukan.');
            }

            $defaultKategori = KategoriTarif::where('nama_kategori', 'Rumah Tangga')->first() ?? KategoriTarif::first();
            $defaultKategoriId = $defaultKategori ? $defaultKategori->id : 1;
            $defaultTarif = 15000;

            $importedCount = 0;

            for ($i = $headerIndex + 1; $i < count($rows); $i++) {
                $row = $rows[$i];

                if (empty($row) || !isset($row[$colNama]) || empty(trim($row[$colNama]))) {
                    continue;
                }

                $nama = trim($row[$colNama]);
                $rtVal = isset($row[$colRt]) ? trim($row[$colRt]) : null;
                $rwVal = isset($row[$colRw]) ? trim($row[$colRw]) : null;
                $hpVal = ($colHp !== false && isset($row[$colHp])) ? trim($row[$colHp]) : null;
                $alamatVal = ($colAlamat !== false && isset($row[$colAlamat])) ? trim($row[$colAlamat]) : null;

                if (empty($rtVal) && empty($rwVal)) {
                    continue;
                }

                $rwNum = intval(preg_replace('/[^0-9]/', '', $rwVal)) ?: 1;
                $rwName = 'RW ' . sprintf('%02d', $rwNum);
                $rw = Rw::firstOrCreate(
                    ['nama_rw' => $rwName],
                    ['ketua_nama' => 'Ketua ' . $rwName, 'is_active' => true]
                );

                $rtNum = intval(preg_replace('/[^0-9]/', '', $rtVal)) ?: 1;
                $rtName = 'RT ' . sprintf('%02d', $rtNum);
                $rt = Rt::firstOrCreate(
                    ['nama_rt' => $rtName, 'rw_id' => $rw->id],
                    ['ketua_nama' => 'Ketua ' . $rtName, 'is_active' => true]
                );

                Warga::create([
                    'rt_id' => $rt->id,
                    'kategori_tarif_id' => $defaultKategoriId,
                    'nama_kepala_keluarga' => $nama,
                    'alamat' => $alamatVal,
                    'no_hp' => $hpVal,
                    'tarif_bulanan' => $defaultTarif,
                    'status' => 'aktif',
                ]);

                $importedCount++;
            }

            return back()->with('success', "$importedCount data warga berhasil diimport.");

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengimport data: ' . $e->getMessage());
        }
    }
}
