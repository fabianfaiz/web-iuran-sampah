<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Rt;
use App\Models\Rw;
use Illuminate\Http\Request;

class RtController extends Controller
{
    public function index()
    {
        $rts = Rt::with(['rw'])->withCount('warga')->orderBy('rw_id')->orderByRaw('LENGTH(nama_rt), nama_rt')->get();
        $groupedRts = $rts->groupBy('rw_id');
        return view('data-rt.index', compact('groupedRts'));
    }

    public function create()
    {
        $rws = Rw::where('is_active', true)->get();
        return view('data-rt.form', compact('rws'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rw_id'      => 'required|exists:rws,id',
            'nama_rt'    => 'required|string|max:20',
            'ketua_nama' => 'nullable|string|max:100',
            'no_hp'      => 'nullable|string|max:30',
            'keterangan' => 'nullable|string',
        ]);
        Rt::create(array_merge($validated, ['is_active' => true]));

        return redirect()->route('admin.rt.index')->with('success', 'RT berhasil ditambahkan.');
    }

    public function edit(Rt $rt)
    {
        $rws = Rw::where('is_active', true)->get();
        return view('data-rt.form', compact('rt', 'rws'));
    }

    public function update(Request $request, Rt $rt)
    {
        $validated = $request->validate([
            'rw_id'      => 'required|exists:rws,id',
            'nama_rt'    => 'required|string|max:20',
            'ketua_nama' => 'nullable|string|max:100',
            'no_hp'      => 'nullable|string|max:30',
            'keterangan' => 'nullable|string',
        ]);

        $rt->update($validated);

        return redirect()->route('admin.rt.index')->with('success', 'RT berhasil diperbarui.');
    }

    public function destroy(Rt $rt)
    {
        \Illuminate\Support\Facades\DB::transaction(function() use ($rt) {
            foreach ($rt->warga as $w) {
                $w->iuranWarga()->delete();
                $w->forceDelete();
            }
            $rt->delete();
        });
        return redirect()->route('admin.rt.index')->with('success', 'RT berhasil dihapus.');
    }
}
