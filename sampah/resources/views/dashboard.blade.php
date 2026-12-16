@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row">
    <div class="col-12 col-sm-6 col-lg-4 mb-3">
        <div class="small-box bg-success shadow-sm">
            <div class="inner">
                <h3>Rp {{ number_format($stats['total_terkumpul'], 0, ',', '.') }}</h3>
                <p class="font-weight-bold">Total Terkumpul Bulan Ini</p>
            </div>
            <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            <a href="{{ route('admin.laporan.iuran') }}" class="small-box-footer">Lihat Laporan <i class="fas fa-arrow-circle-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4 mb-3">
        <div class="small-box bg-info shadow-sm">
            <div class="inner">
                <h3>{{ $stats['sudah_bayar'] }}</h3>
                <p class="font-weight-bold">Warga Sudah Bayar (Lunas)</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <a href="{{ route('admin.laporan.iuran') }}?status=sudah_bayar" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right ms-1"></i></a>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-lg-4 mb-3">
        <div class="small-box bg-warning shadow-sm">
            <div class="inner">
                <h3>{{ $stats['belum_bayar'] }}</h3>
                <p class="font-weight-bold">Warga Belum Bayar</p>
            </div>
            <div class="icon"><i class="fas fa-exclamation-circle text-white"></i></div>
            <a href="{{ route('admin.laporan.iuran') }}?status=belum_bayar" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right ms-1"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart -->
    <div class="col-12 col-lg-8 mb-4">
        <div class="card shadow-sm h-100 mb-0">
            <div class="card-header bg-white d-flex align-items-center py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-chart-bar text-success me-2"></i>Tren Iuran 6 Bulan Terakhir</h5>
            </div>
            <div class="card-body">
                <canvas id="chartIuran" height="120"></canvas>
            </div>
        </div>
    </div>
    <!-- Periode Info & Info Cepat -->
    <div class="col-12 col-lg-4 mb-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex align-items-center py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-calendar-check text-info me-2"></i>Periode Aktif</h5>
            </div>
            <div class="card-body">
                @if ($periodeAktif)
                    <div class="text-center py-2">
                        <div class="h3 font-weight-bold text-success mb-1">{{ $periodeAktif->label }}</div>
                        <div class="text-muted small">{{ $periodeAktif->tanggal_mulai->format('d M') }} - {{ $periodeAktif->tanggal_selesai->format('d M Y') }}</div>
                    </div>
                    @php
                        $total = $stats['sudah_bayar'] + $stats['belum_bayar'];
                        $pct   = $total > 0 ? round(($stats['sudah_bayar']/$total)*100) : 0;
                    @endphp
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="font-weight-bold">Progress Pembayaran</small>
                            <small class="font-weight-bold">{{ $pct }}%</small>
                        </div>
                        <div class="progress" style="height:12px;border-radius:6px">
                            <div class="progress-bar bg-success" style="width:{{ $pct }}%" role="progressbar"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <small class="text-success font-weight-bold">{{ $stats['sudah_bayar'] }} Lunas</small>
                            <small class="text-danger font-weight-bold">{{ $stats['belum_bayar'] }} Belum</small>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-3x mb-3 d-block"></i>
                        Tidak ada periode aktif.
                        <a href="{{ route('admin.periode.index') }}" class="d-block mt-2">Buat Periode Baru</a>
                    </div>
                @endif
            </div>
        </div>
        <div class="card shadow-sm mb-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-info-circle text-warning me-2"></i>Info Cepat</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-users text-primary me-2"></i>Total Warga Aktif</span>
                        <strong class="badge badge-primary px-2 py-1">{{ $stats['total_warga'] }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-home text-info me-2"></i>Jumlah RT</span>
                        <strong class="badge badge-info px-2 py-1">{{ $stats['total_rt'] }} RT</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Rekap Per RT -->
@if (count($rekapPerRt) > 0)
<div class="row">
    <div class="col-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-table text-primary me-2"></i>Status Pembayaran Per RT - {{ $periodeAktif?->label }}</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0 w-100">
                        <thead class="thead-light">
                            <tr>
                                <th class="px-3 py-2">RT / RW</th>
                                <th class="text-center px-3 py-2">Total Warga</th>
                                <th class="text-center px-3 py-2">Sudah Bayar</th>
                                <th class="text-center px-3 py-2">Belum Bayar</th>
                                <th class="text-right px-3 py-2">Total Nominal</th>
                                <th class="text-center px-3 py-2" style="width: 140px;">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rekapPerRt as $r)
                            <tr>
                                <td class="px-3 font-weight-bold text-dark">{{ $r['nama'] }}</td>
                                <td class="text-center">{{ $r['total_warga'] }}</td>
                                <td class="text-center"><span class="badge badge-success px-2 py-1">{{ $r['sudah_bayar'] }}</span></td>
                                <td class="text-center"><span class="badge badge-danger px-2 py-1">{{ $r['belum_bayar'] }}</span></td>
                                <td class="text-right font-weight-bold text-success">Rp {{ number_format($r['total_nominal'],0,',','.') }}</td>
                                <td class="px-3 text-center">
                                    <div class="progress mb-1" style="height:8px;border-radius:4px">
                                        <div class="progress-bar bg-success" style="width:{{ $r['persen'] }}%"></div>
                                    </div>
                                    <small class="text-muted font-weight-bold">{{ $r['persen'] }}%</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="thead-light font-weight-bold">
                            <tr>
                                <td class="px-3">TOTAL</td>
                                <td class="text-center">{{ $rekapPerRt->sum('total_warga') }}</td>
                                <td class="text-center text-success">{{ $rekapPerRt->sum('sudah_bayar') }}</td>
                                <td class="text-center text-danger">{{ $rekapPerRt->sum('belum_bayar') }}</td>
                                <td class="text-right text-success">Rp {{ number_format($rekapPerRt->sum('total_nominal'),0,',','.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const ctx = document.getElementById('chartIuran');
    if (ctx) {
        const labels = @json(array_column($chartData, 'label'));
        const data   = @json(array_column($chartData, 'total'));

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Total Iuran (Rp)',
                    data,
                    backgroundColor: 'rgba(46,158,91,0.75)',
                    borderColor: '#1a6b3c',
                    borderWidth: 2,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: val => 'Rp ' + val.toLocaleString('id-ID')
                        },
                        grid: { color: 'rgba(0,0,0,0.06)' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
