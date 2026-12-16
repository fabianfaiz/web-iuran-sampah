@extends('layouts.app')

@section('title', 'Cetak Tarikan Per RT')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <!-- Card Filter & Aksi -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 px-3">
            <h5 class="card-title mb-0 font-weight-bold text-dark">
                <i class="fas fa-filter text-primary me-2"></i>Filter & Cetak Struk Tarikan Per RT
            </h5>
        </div>
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('admin.laporan.per-rt') }}">
                <div class="row align-items-end">
                    <!-- Filter Periode -->
                    <div class="col-12 col-md-3 mb-3">
                        <label class="form-label font-weight-bold text-dark small mb-1">Periode Iuran</label>
                        <select name="periode_id" class="form-control custom-select">
                            @foreach($periodes as $p)
                                <option value="{{ $p->id }}" {{ $selectedPeriode == $p->id ? 'selected' : '' }}>
                                    {{ $p->label }} {{ $p->status === 'aktif' ? '(Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter RW -->
                    <div class="col-12 col-md-3 mb-3">
                        <label class="form-label font-weight-bold text-dark small mb-1">Filter RW</label>
                        <select name="rw" class="form-control custom-select">
                            <option value="">-- Semua RW --</option>
                            @foreach($listRw as $rwVal)
                                <option value="{{ $rwVal }}" {{ $selectedRw == $rwVal ? 'selected' : '' }}>
                                    RW {{ sprintf('%02d', (int)$rwVal) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter RT -->
                    <div class="col-12 col-md-3 mb-3">
                        <label class="form-label font-weight-bold text-dark small mb-1">Filter RT</label>
                        <select name="rt" class="form-control custom-select">
                            <option value="">-- Semua RT --</option>
                            @foreach($listRt as $rtVal)
                                <option value="{{ $rtVal }}" {{ $selectedRt == $rtVal ? 'selected' : '' }}>
                                    RT {{ sprintf('%02d', (int)$rtVal) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tombol Terapkan & Reset -->
                    <div class="col-12 col-md-3 mb-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1 font-weight-bold">
                            <i class="fas fa-search me-1"></i> Terapkan
                        </button>
                        <a href="{{ route('admin.laporan.per-rt') }}" class="btn btn-outline-secondary flex-grow-1">
                            Reset
                        </a>
                    </div>
                </div>

                <hr class="my-2">

                <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
                    <div class="text-muted small">
                        <i class="fas fa-info-circle text-info me-1"></i> Format cetak otomatis menyesuaikan nota fisik resmi tarikan RT.
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-outline-primary px-3 font-weight-bold" data-toggle="modal" data-target="#modalImportExcel">
                            <i class="fas fa-file-excel me-1"></i> Import Excel Baru
                        </button>
                        <a href="{{ route('admin.laporan.cetak-nota-sensus', ['rw' => $selectedRw, 'rt' => $selectedRt, 'periode_id' => $selectedPeriode]) }}" 
                           target="_blank" 
                           class="btn btn-success px-3 font-weight-bold">
                            <i class="fas fa-print me-1"></i> Cetak Struk Sensus RT (Sesuai Filter)
                        </a>
                        <a href="{{ route('admin.laporan.cetak-nota-sensus') }}" 
                           target="_blank" 
                           class="btn btn-dark px-3 font-weight-bold">
                            <i class="fas fa-print me-1"></i> Cetak Semua RT (29 RT)
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Pratinjau Data Sensus RT -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 px-3">
            <h5 class="m-0 text-dark font-weight-bold" style="font-size: 1.05rem;">
                <i class="fas fa-table text-primary me-2"></i>Pratinjau Data Sensus & Target Tarikan
            </h5>
            <span class="badge badge-info px-3 py-2 font-weight-bold" style="font-size: 0.85rem;">
                Total: {{ count($sensusData) }} RT Ditemukan
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0" style="min-width: 650px;">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center" style="width: 120px;">Wilayah</th>
                            <th>Rincian Objek Tarikan (Rumah, Warung, Kos, Toko, dll.)</th>
                            <th class="text-right" style="width: 170px;">Estimasi Total RT</th>
                            <th class="text-center" style="width: 230px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sensusData as $row)
                            <tr class="sensus-row" data-modal="#modalDetailSensus{{ $row->id }}" style="cursor: pointer;">
                                <td class="text-center align-middle">
                                    <span class="badge badge-secondary mb-1 d-inline-block px-2 py-1">RW {{ sprintf('%02d', (int)$row->rw) }}</span>
                                    <br>
                                    <span class="badge badge-primary px-2 py-1">RT {{ sprintf('%02d', (int)$row->rt) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2 py-1">
                                        @foreach($row->rincian_tarikan as $item)
                                            <span class="border rounded px-2 py-1 bg-light text-dark small">
                                                <strong>{{ $item['nama'] }}:</strong> {{ $item['jumlah'] }} unit
                                                <span class="text-muted">(Rp {{ number_format($item['subtotal'], 0, ',', '.') }})</span>
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="text-right font-weight-bold text-success align-middle" style="font-size: 1.05rem;">
                                    Rp {{ number_format($row->total_nominal, 0, ',', '.') }}
                                </td>
                                <td class="text-center align-middle">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-info px-2 text-white btn-open-modal" data-target="#modalDetailSensus{{ $row->id }}" title="Lihat Detail Sensus">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </button>
                                        <button type="button" class="btn btn-sm btn-warning px-2 btn-open-modal" data-target="#modalEditSensus{{ $row->id }}" title="Edit Data Sensus">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </button>
                                        <a href="{{ route('admin.laporan.cetak-nota-sensus', ['rw' => $row->rw, 'rt' => $row->rt, 'periode_id' => $selectedPeriode]) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-success px-2" title="Cetak Struk">
                                            <i class="fas fa-print me-1"></i> Cetak
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="fas fa-info-circle me-1"></i> Tidak ada data sensus RT yang cocok dengan filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Sensus RT (Sesuai File Excel) -->
@foreach($sensusData as $row)
<div class="modal fade" id="modalDetailSensus{{ $row->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-3 px-4">
                <div>
                    <h5 class="modal-title font-weight-bold mb-0">
                        <i class="fas fa-file-invoice me-2"></i>Detail Sensus RT {{ sprintf('%02d', (int)$row->rt) }} / RW {{ sprintf('%02d', (int)$row->rw) }}
                    </h5>
                    <small class="text-white-50">Data Sensus Tarikan Sampah Desa Balongbesuk</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 bg-light">
                <!-- Info Header Ringkas -->
                <div class="row mb-3">
                    <div class="col-6 col-md-3 mb-2">
                        <div class="bg-white p-3 rounded border text-center h-100">
                            <span class="text-muted d-block small">Wilayah RW</span>
                            <span class="font-weight-bold text-dark" style="font-size: 1.1rem;">RW {{ sprintf('%02d', (int)$row->rw) }}</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="bg-white p-3 rounded border text-center h-100">
                            <span class="text-muted d-block small">Wilayah RT</span>
                            <span class="font-weight-bold text-primary" style="font-size: 1.1rem;">RT {{ sprintf('%02d', (int)$row->rt) }}</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="bg-white p-3 rounded border text-center h-100">
                            <span class="text-muted d-block small">Ketua RT</span>
                            <span class="font-weight-bold text-dark d-block">{{ $row->ketua_rt_nama ?: '-' }}</span>
                            @if($row->ketua_rt_no_hp)
                                @php
                                    $cleanRtPhone = preg_replace('/[^0-9]/', '', $row->ketua_rt_no_hp);
                                    if (str_starts_with($cleanRtPhone, '0')) {
                                        $cleanRtPhone = '62' . substr($cleanRtPhone, 1);
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $cleanRtPhone }}" target="_blank" class="badge badge-light border text-success mt-1 px-2 py-1" style="font-size: 0.75rem;" title="Hubungi Ketua RT via WhatsApp">
                                    <i class="fab fa-whatsapp me-1"></i>{{ $row->ketua_rt_no_hp }}
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="bg-white p-3 rounded border text-center h-100">
                            <span class="text-muted d-block small">Total Target Retribusi</span>
                            <span class="font-weight-bold text-success" style="font-size: 1.05rem;">Rp {{ number_format($row->total_nominal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Bagian 1: Data Kolom Asli File Excel -->
                <div class="card border mb-3">
                    <div class="card-header bg-white py-2 px-3">
                        <span class="font-weight-bold text-dark small text-uppercase">
                            <i class="fas fa-file-excel text-success me-1"></i> Data Kolom File Excel (.xlsx)
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="bg-light">
                                    <tr class="text-center small font-weight-bold">
                                        <th>Rumah</th>
                                        <th>Warung</th>
                                        <th>Toko / Peracangan</th>
                                        <th>Kosan</th>
                                        <th>Klinik</th>
                                        <th>Perusahaan</th>
                                        <th>Sekolah</th>
                                        <th>Kontrakan</th>
                                        <th>Lain-lain</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="text-center font-weight-bold text-dark">
                                        <td><span class="badge badge-primary px-2 py-1">{{ $row->rumah }}</span></td>
                                        <td>{{ $row->warung ?: '0' }}</td>
                                        <td>{{ $row->toko ?: '0' }}</td>
                                        <td>{{ $row->kos ?: '0' }}</td>
                                        <td>{{ $row->klinik ?: '0' }}</td>
                                        <td>{{ $row->perusahaan ?: '0' }}</td>
                                        <td>{{ $row->sekolah ?: '0' }}</td>
                                        <td>{{ $row->kontrakan ?: '0' }}</td>
                                        <td class="text-left"><small>{{ $row->lain_lain ?: '-' }}</small></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Rincian Kalkulasi dan Nilai Struk Retribusi -->
                <div class="card border mb-0">
                    <div class="card-header bg-white py-2 px-3">
                        <span class="font-weight-bold text-dark small text-uppercase">
                            <i class="fas fa-calculator text-primary me-1"></i> Rincian Objek & Kalkulasi Nilai Retribusi RT
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 40px;" class="text-center">#</th>
                                    <th>Kategori / Keterangan Objek</th>
                                    <th class="text-center" style="width: 110px;">Jumlah Unit</th>
                                    <th class="text-right" style="width: 130px;">Tarif Retribusi</th>
                                    <th class="text-right" style="width: 150px;">Subtotal (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($row->rincian_tarikan as $item)
                                    <tr>
                                        <td class="text-center text-muted">{{ $no++ }}</td>
                                        <td>
                                            <strong>{{ $item['label'] }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-light border">{{ $item['jumlah'] }} {{ $item['satuan'] ?? 'unit' }}</span>
                                        </td>
                                        <td class="text-right text-muted">
                                            Rp {{ number_format($item['tarif'], 0, ',', '.') }}
                                        </td>
                                        <td class="text-right font-weight-bold text-dark">
                                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light font-weight-bold">
                                <tr>
                                    <td colspan="4" class="text-right text-dark">TOTAL TARGET RETRIBUSI RT:</td>
                                    <td class="text-right text-success" style="font-size: 1.1rem;">
                                        Rp {{ number_format($row->total_nominal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white d-flex justify-content-between py-2 px-4">
                <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-warning px-3 font-weight-bold" onclick="$('#modalDetailSensus{{ $row->id }}').modal('hide'); setTimeout(function(){ $('#modalEditSensus{{ $row->id }}').modal('show'); }, 350);">
                        <i class="fas fa-edit me-1"></i> Edit Data
                    </button>
                    <a href="{{ route('admin.laporan.cetak-nota-sensus', ['rw' => $row->rw, 'rt' => $row->rt, 'periode_id' => $selectedPeriode]) }}" 
                       target="_blank" 
                       class="btn btn-success px-3 font-weight-bold">
                        <i class="fas fa-print me-1"></i> Cetak Struk RT Ini
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Sensus RT untuk setiap baris -->
<div class="modal fade" id="modalEditSensus{{ $row->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark py-3">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-edit me-2"></i>Edit Data Sensus RT {{ sprintf('%02d', (int)$row->rt) }} / RW {{ sprintf('%02d', (int)$row->rw) }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.laporan.sensus-rt.update', $row) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Jumlah Rumah (Unit)</label>
                            <input type="number" name="rumah" class="form-control" value="{{ $row->rumah }}" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Warung</label>
                            <input type="text" name="warung" class="form-control" value="{{ $row->warung }}" placeholder="Cth: 0, 2, atau deskripsi">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Toko / Peracangan</label>
                            <input type="text" name="toko" class="form-control" value="{{ $row->toko }}" placeholder="Cth: 0, 3, atau 2 ruko">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Tempat Kos</label>
                            <input type="text" name="kos" class="form-control" value="{{ $row->kos }}" placeholder="Cth: 0, 2 kos, 8 kamar">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Klinik</label>
                            <input type="text" name="klinik" class="form-control" value="{{ $row->klinik }}">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Perusahaan / Pabrik</label>
                            <input type="text" name="perusahaan" class="form-control" value="{{ $row->perusahaan }}">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Sekolah / Lembaga</label>
                            <input type="text" name="sekolah" class="form-control" value="{{ $row->sekolah }}">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Kontrakan</label>
                            <input type="text" name="kontrakan" class="form-control" value="{{ $row->kontrakan }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Lain-lain / Catatan Tambahan</label>
                            <input type="text" name="lain_lain" class="form-control" value="{{ $row->lain_lain }}" placeholder="Keterangan lain-lain...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning px-3 font-weight-bold"><i class="fas fa-save me-1"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Modal Import File Excel Sensus RT -->
<div class="modal fade" id="modalImportExcel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-file-excel me-2"></i>Import Data Sensus RT (.xlsx / .xls)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.laporan.sensus-rt.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 px-3 small mb-3">
                        <i class="fas fa-info-circle me-1"></i> Upload file Excel rekap sensus RT terbaru (format kolom: No, RW, RT, Rumah, Warung, Toko, Kos, Klinik, Perusahaan, Sekolah, Kontrakan, Lain-lain).
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark mb-2">Pilih File Excel Baru</label>
                        <input type="file" name="file_excel" class="form-control-file border p-2 rounded w-100" accept=".xlsx,.xls" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-3 font-weight-bold">
                        <i class="fas fa-upload me-1"></i> Upload & Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Tombol Detail & Edit modal trigger
    $(document).on('click', '.btn-open-modal', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var targetModal = $(this).data('target') || $(this).attr('data-target');
        if (targetModal) {
            $(targetModal).modal('show');
        }
    });

    // Klik pada baris tabel membuka modal detail
    $(document).on('click', '.sensus-row', function(e) {
        if ($(e.target).closest('button, a, input, select, textarea').length) {
            return;
        }
        var targetModal = $(this).data('modal') || $(this).attr('data-modal');
        if (targetModal) {
            $(targetModal).modal('show');
        }
    });
});
</script>
@endpush