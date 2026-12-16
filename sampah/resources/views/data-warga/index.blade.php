@extends('layouts.app')

@section('title', 'Data Warga')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 px-3">
        <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-users text-primary me-2"></i>Data Warga</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.warga.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="fas fa-plus me-1"></i>Tambah Warga
            </a>
            <button class="btn btn-success btn-sm px-3" data-toggle="modal" data-target="#modalImport">
                <i class="fas fa-file-import me-1"></i>Import Excel
            </button>
        </div>
    </div>
    <!-- Filter -->
    <div class="card-body border-bottom pb-3 px-3">
        <form method="GET" class="row align-items-end">
            <div class="col-12 col-sm-6 col-md-4 mb-2">
                <label class="form-label small font-weight-bold mb-1">Cari Nama</label>
                <input type="text" name="cari" class="form-control custom-select" placeholder="Nama Kepala Keluarga..." value="{{ request('cari') }}">
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <label class="form-label small font-weight-bold mb-1">RT / RW</label>
                <select name="rt_id" class="form-control custom-select">
                    <option value="">Semua RT</option>
                    @foreach($rts as $rt)
                        <option value="{{ $rt->id }}" {{ request('rt_id') == $rt->id ? 'selected' : '' }}>{{ $rt->nama_rt }}/{{ $rt->rw->nama_rw ?? '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <label class="form-label small font-weight-bold mb-1">Kategori Tarif</label>
                <select name="kategori" class="form-control custom-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2 mb-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary flex-grow-1"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-secondary flex-grow-1">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0" style="min-width: 580px;">
                <thead class="thead-light">
                    <tr>
                        <th class="px-3">Nama Warga</th>
                        <th class="px-3">RT / RW</th>
                        <th class="px-3">Kategori</th>
                        <th class="text-right px-3">Tarif/Bulan</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($warga as $w)
                        <tr>
                            <td class="px-3">
                                <strong class="text-dark">{{ $w->nama_kepala_keluarga }}</strong>
                                @if ($w->alamat)<br><small class="text-muted">{{ $w->alamat }}</small>@endif
                            </td>
                            <td class="px-3">{{ $w->rt->nama_rt ?? '-' }} / {{ $w->rt->rw->nama_rw ?? '-' }}</td>
                            <td class="px-3">
                                <span class="badge badge-light text-dark border px-2 py-1">{{ $w->kategoriTarif->nama_kategori ?? '-' }}</span>
                            </td>
                            <td class="text-right px-3 font-weight-bold text-success">Rp {{ number_format($w->tarif_bulanan, 0, ',', '.') }}</td>
                            <td class="text-center px-3">
                                <a href="{{ route('admin.warga.edit', $w) }}" class="btn btn-xs btn-warning px-2" title="Edit"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.warga.destroy', $w) }}" class="d-inline" onsubmit="return confirm('Yakin hapus data warga ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger px-2" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data warga ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $warga->links() }}
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="modalImportLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-3">
                <h5 class="modal-title font-weight-bold" id="modalImportLabel"><i class="fas fa-file-excel me-2"></i>Import Data Warga dari Excel</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.warga.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold text-dark mb-2">Pilih File Excel (.xlsx, .xls)</label>
                        <input type="file" name="file" class="form-control p-1" accept=".xlsx, .xls, .csv" required>
                        <small class="text-muted d-block mt-2">
                            Pastikan format kolom Excel berisi:<br>
                            <strong>NO, NAMA, RT, RW, NO HP, ALAMAT RUMAH</strong>
                        </small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-3"><i class="fas fa-upload me-1"></i>Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
