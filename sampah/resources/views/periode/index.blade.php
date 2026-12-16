@extends('layouts.app')

@section('title', 'Manajemen Periode')

@section('content')
<div class="row">
    <div class="col-12 col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Tambah Periode Baru</h5>
            </div>
            <div class="card-body p-3 p-md-4">
                <form method="POST" action="{{ route('admin.periode.store') }}">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">Bulan *</label>
                        <select name="bulan" class="form-control custom-select" required>
                            @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                                <option value="{{ $i+1 }}" {{ now()->month == $i+1 ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-1">Tahun *</label>
                        <input type="number" name="tahun" class="form-control" value="{{ now()->year }}" min="2020" max="2099" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 font-weight-bold py-2"><i class="fas fa-plus me-1"></i>Tambah Periode</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-8 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-calendar-alt text-info me-2"></i>Daftar Periode</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0" style="min-width: 520px;">
                        <thead class="thead-light">
                            <tr>
                                <th class="px-3">Label Periode</th>
                                <th class="px-3">Tgl Mulai</th>
                                <th class="px-3">Tgl Selesai</th>
                                <th class="text-center px-3">Status</th>
                                <th class="text-center px-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($periode as $p)
                                <tr>
                                    <td class="px-3 font-weight-bold text-dark">{{ $p->label }}</td>
                                    <td class="px-3">{{ $p->tanggal_mulai->format('d/m/Y') }}</td>
                                    <td class="px-3">{{ $p->tanggal_selesai->format('d/m/Y') }}</td>
                                    <td class="text-center px-3">
                                        <span class="badge badge-{{ $p->status==='aktif'?'success':'secondary' }} px-2 py-1">{{ ucfirst($p->status) }}</span>
                                    </td>
                                    <td class="text-center px-3">
                                        @if ($p->status === 'aktif')
                                        <form method="POST" action="{{ route('admin.periode.tutup', $p) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menutup periode {{ $p->label }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-xs btn-warning px-2" title="Tutup Periode"><i class="fas fa-lock me-1"></i> Tutup</button>
                                        </form>
                                        @else
                                        <form method="POST" action="{{ route('admin.periode.aktifkan', $p) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-xs btn-success px-2" title="Aktifkan Periode"><i class="fas fa-unlock me-1"></i> Aktifkan</button>
                                        </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.periode.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus periode {{ $p->label }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-danger px-2" title="Hapus Periode"><i class="fas fa-trash me-1"></i> Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data periode.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3">{{ $periode->links() }}</div>
        </div>
    </div>
</div>
@endsection
