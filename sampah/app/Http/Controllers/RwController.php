<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Rw;
use Illuminate\Http\Request;

class RwController extends Controller
{
    public function index()
    {
        $rws = Rw::withCount('rts')->orderByRaw('LENGTH(nama_rw), nama_rw')->paginate(15);
        return view('data-rw.index', compact('rws'));
    }

    public function create() { return view('data-rw.form'); }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rw'    => 'required|string|max:20',
            'ketua_nama' => 'nullable|string|max:100',
            'no_hp'      => 'nullable|string|max:30',
            'keterangan' => 'nullable|string',
        ]);
        Rw::create(array_merge($validated, ['is_active' => true]));
        return redirect()->route('admin.rw.index')->with('success', 'RW berhasil ditambahkan.');
    }

    public function edit(Rw $rw) { return view('data-rw.form', compact('rw')); }

    public function update(Request $request, Rw $rw)
    {
        $validated = $request->validate([
            'nama_rw'    => 'required|string|max:20',
            'ketua_nama' => 'nullable|string|max:100',
            'no_hp'      => 'nullable|string|max:30',
            'keterangan' => 'nullable|string',
            'is_active'  => 'boolean',
        ]);
        $rw->update($validated);
        return redirect()->route('admin.rw.index')->with('success', 'RW berhasil diperbarui.');
    }

    public function destroy(Rw $rw)
    {
        \Illuminate\Support\Facades\DB::transaction(function() use ($rw) {
            foreach ($rw->rts as $rt) {
                foreach ($rt->warga as $w) {
                    $w->iuranWarga()->delete();
                    $w->forceDelete();
                }
                $rt->delete();
            }
            $rw->delete();
        });
        return redirect()->route('admin.rw.index')->with('success', 'RW berhasil dihapus.');
    }
}
