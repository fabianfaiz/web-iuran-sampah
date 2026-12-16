<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\KategoriTarif;
use Illuminate\Http\Request;

class KategoriTarifController extends Controller
{
    public function index()
    {
        $kategori = KategoriTarif::withCount('warga')->get();
        return view('kategori-tarif.index', compact('kategori'));
    }

    public function create() { return view('kategori-tarif.form'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'tarif'         => 'required|string|max:100',
            'keterangan'    => 'nullable|string',
        ]);
        KategoriTarif::create(array_merge($validated, ['is_active' => true]));
        return redirect()->route('admin.kategori-tarif.index')->with('success', 'Kategori tarif berhasil ditambahkan.');
    }

    public function edit(KategoriTarif $kategoriTarif) { return view('kategori-tarif.form', ['kategori' => $kategoriTarif]); }

    public function update(Request $request, KategoriTarif $kategoriTarif)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'tarif'         => 'required|string|max:100',
            'keterangan'    => 'nullable|string',
            'is_active'     => 'boolean',
        ]);
        $kategoriTarif->update($validated);
        return redirect()->route('admin.kategori-tarif.index')->with('success', 'Kategori tarif berhasil diperbarui.');
    }

    public function destroy(KategoriTarif $kategoriTarif)
    {
        if ($kategoriTarif->warga()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan warga.');
        }
        $kategoriTarif->delete();
        return redirect()->route('admin.kategori-tarif.index')->with('success', 'Kategori tarif berhasil dihapus.');
    }
}
