@extends('layouts.app')

@section('title', 'Iuran Periode ' . $periode->label)

@section('content')
<div class="row mb-3">
    <div class="col-12 col-sm-6 col-md-4 mb-3">
        <div class="info-box bg-success shadow-sm">
            <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text font-weight-bold">Warga Lunas</span>
                <span class="info-box-number">{{ $jumlahBayar }}</span>
                <div class="progress"><div class="progress-bar" style="width:{{ $jumlahBayar + $jumlahBelum > 0 ? round($jumlahBayar/($jumlahBayar+$jumlahBelum)*100) : 0 }}%"></div></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-4 mb-3">
        <div class="info-box bg-danger shadow-sm">
            <span class="info-box-icon"><i class="fas fa-times-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text font-weight-bold">Belum Bayar</span>
                <span class="info-box-number">{{ $jumlahBelum }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-4 mb-3">
        <div class="info-box bg-info shadow-sm">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text font-weight-bold">Total Terkumpul</span>
                <span class="info-box-number" style="font-size:1.2rem">Rp {{ number_format($totalBayar,0,',','.') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3 px-3">
        <h5 class="card-title mb-3 font-weight-bold"><i class="fas fa-filter text-secondary me-2"></i>Filter & Pencarian</h5>
        <form method="GET" class="row align-items-end">
            <div class="col-12 col-sm-6 col-md-4 mb-2">
                <label class="form-label small font-weight-bold mb-1">RT / RW</label>
                <select name="rt_id" class="form-control custom-select">
                    <option value="">-- Semua RT --</option>
                    @foreach($rts as $rt)
                        <option value="{{ $rt->id }}" {{ $selectedRtId == $rt->id ? 'selected' : '' }}>
                            {{ $rt->nama_rt }} / {{ $rt->rw->nama_rw ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-5 mb-2">
                <label class="form-label small font-weight-bold mb-1">Cari Nama Warga</label>
                <input type="text" name="cari" class="form-control custom-select" placeholder="Cari nama warga..." value="{{ request('cari') }}">
            </div>
            <div class="col-12 col-sm-12 col-md-3 mb-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-search me-1"></i>Terapkan</button>
                <a href="{{ route('admin.iuran.show', $periode) }}" class="btn btn-outline-secondary flex-grow-1">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0" style="min-width: 700px;">
                <thead class="thead-light">
                    <tr>
                        <th class="px-3">Nama Warga</th>
                        <th class="px-3">RT / RW</th>
                        <th class="px-3">Kategori</th>
                        <th class="text-right px-3">Tagihan</th>
                        <th class="text-center px-3">Status</th>
                        <th class="text-center px-3">Tgl Bayar</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($iuranList as $iuran)
                        <tr>
                            <td class="px-3">
                                <strong class="text-dark">{{ $iuran->warga->nama_kepala_keluarga ?? '-' }}</strong>
                            </td>
                            <td class="px-3 small">
                                {{ $iuran->warga->rt->nama_rt ?? '-' }} / {{ $iuran->warga->rt->rw->nama_rw ?? '-' }}
                            </td>
                            <td class="px-3 small">
                                {{ $iuran->warga->kategoriTarif->nama_kategori ?? '-' }}
                            </td>
                            <td class="text-right px-3 font-weight-bold">
                                Rp {{ number_format($iuran->nominal, 0, ',', '.') }}
                            </td>
                            <td class="text-center px-3">
                                @if ($iuran->status === 'sudah_bayar')
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check me-1"></i>Lunas</span>
                                @else
                                    <span class="badge badge-warning px-2 py-1"><i class="fas fa-clock me-1"></i>Belum</span>
                                @endif
                            </td>
                            <td class="text-center px-3 small text-muted">
                                {{ $iuran->tanggal_bayar ? $iuran->tanggal_bayar->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="text-center px-3">
                                @if ($iuran->status === 'sudah_bayar')
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.iuran.kwitansi', $iuran) }}" target="_blank" class="btn btn-xs btn-info px-2" title="Cetak Kwitansi">
                                            <i class="fas fa-print"></i> Kwitansi
                                        </a>
                                        <form method="POST" action="{{ route('admin.iuran.batal', $iuran) }}" class="d-inline" onsubmit="return confirm('Batalkan status lunas iuran ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-xs btn-outline-danger px-2" title="Batal Lunas">
                                                <i class="fas fa-undo"></i> Batal
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.iuran.bayar', $iuran) }}" class="d-inline" onsubmit="return confirm('Konfirmasi pembayaran iuran {{ $iuran->warga->nama_kepala_keluarga ?? "" }}?')">
                                        @csrf
                                        <input type="hidden" name="nominal" value="{{ $iuran->nominal }}">
                                        <input type="hidden" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}">
                                        <input type="hidden" name="metode_bayar" value="tunai">
                                        <button type="submit" class="btn btn-xs btn-success px-3">
                                            <i class="fas fa-check me-1"></i>Bayar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data iuran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        {{ $iuranList->links() }}
    </div>
</div>
@endsection
