@extends('layouts.app')

@section('title', 'Laporan Iuran Sampah')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3 px-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-file-invoice-dollar me-2 text-success"></i>Laporan Iuran</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.laporan.iuran.pdf') }}?{{ http_build_query(request()->all()) }}" target="_blank" class="btn btn-danger btn-sm px-3">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </a>
                <a href="{{ route('admin.laporan.iuran.excel') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success btn-sm px-3">
                    <i class="fas fa-file-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>
        <!-- Filter Form -->
        <form method="GET" class="row align-items-end mt-3">
            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <label class="form-label small font-weight-bold mb-1">Periode</label>
                <select name="periode_id" class="form-control custom-select">
                    <option value="">Semua Periode</option>
                    @foreach($allPeriode as $p)
                        <option value="{{ $p->id }}" {{ request('periode_id')==$p->id?'selected':'' }}>{{ $p->label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <label class="form-label small font-weight-bold mb-1">RT / RW</label>
                <select name="rt_id" class="form-control custom-select">
                    <option value="">Semua RT</option>
                    @foreach($rts as $rt)
                        <option value="{{ $rt->id }}" {{ request('rt_id')==$rt->id?'selected':'' }}>{{ $rt->nama_rt }}/{{ $rt->rw->nama_rw ?? '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-2">
                <label class="form-label small font-weight-bold mb-1">Status Pembayaran</label>
                <select name="status" class="form-control custom-select">
                    <option value="">Semua Status</option>
                    <option value="sudah_bayar" {{ request('status')=='sudah_bayar'?'selected':'' }}>Lunas</option>
                    <option value="belum_bayar" {{ request('status')=='belum_bayar'?'selected':'' }}>Belum Bayar</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary flex-grow-1"><i class="fas fa-filter me-1"></i>Filter</button>
                <a href="{{ route('admin.laporan.iuran') }}" class="btn btn-outline-secondary flex-grow-1">Reset</a>
            </div>
        </form>
    </div>
    @if ($periode)
    <div class="card-body border-bottom py-2 px-3 bg-light">
        <div class="d-flex flex-wrap gap-4">
            <div><small class="text-muted font-weight-bold">Periode Active:</small> <span class="font-weight-bold text-dark ms-1">{{ $periode->label }}</span></div>
            <div><small class="text-muted font-weight-bold">Total Terkumpul:</small> <span class="font-weight-bold text-success ms-1">Rp {{ number_format($totalNominal,0,',','.') }}</span></div>
            <div><small class="text-muted font-weight-bold">Jumlah Data:</small> <span class="font-weight-bold text-dark ms-1">{{ $iuran->total() }} warga</span></div>
        </div>
    </div>
    @endif
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle w-100">
                <thead class="thead-light">
                    <tr>
                        <th class="px-3">Nama Warga</th>
                        <th class="px-3">RT/RW</th>
                        <th class="px-3">Kategori</th>
                        <th class="px-3">Periode</th>
                        <th class="text-right px-3">Nominal</th>
                        <th class="text-center px-3">Status</th>
                        <th class="px-3">Tgl Bayar</th>
                        <th class="px-3">No. Kwitansi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($iuran as $row)
                        <tr class="{{ $row->status === 'sudah_bayar' ? 'table-success' : '' }}">
                            <td class="px-3 font-weight-bold">{{ $row->warga->nama_kepala_keluarga ?? '-' }}</td>
                            <td class="px-3">{{ $row->warga->rt->nama_rt ?? '-' }}/{{ $row->warga->rt->rw->nama_rw ?? '-' }}</td>
                            <td class="px-3"><span class="badge badge-light text-dark border">{{ $row->warga->kategoriTarif->nama_kategori ?? '-' }}</span></td>
                            <td class="px-3 font-weight-bold">{{ $row->periode->label }}</td>
                            <td class="text-right px-3 font-weight-bold text-success">Rp {{ number_format($row->nominal,0,',','.') }}</td>
                            <td class="text-center px-3">{!! $row->status_badge !!}</td>
                            <td class="px-3">{{ $row->tanggal_bayar ? $row->tanggal_bayar->format('d/m/Y') : '-' }}</td>
                            <td class="px-3 font-monospace small font-weight-bold">{{ $row->no_kwitansi ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data iuran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">{{ $iuran->links() }}</div>
</div>
@endsection
