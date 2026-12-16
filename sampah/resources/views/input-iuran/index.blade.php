@extends('layouts.app')

@section('title', 'Kelola Iuran Warga')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3 px-3">
        <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-calendar-alt text-primary me-2"></i>Daftar Periode Iuran</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0" style="min-width: 580px;">
                <thead class="thead-light">
                    <tr>
                        <th class="px-3">Periode</th>
                        <th class="text-center px-3">Total Warga Aktif</th>
                        <th class="text-center px-3">Warga Sudah Bayar</th>
                        <th class="text-right px-3">Total Terkumpul</th>
                        <th class="text-center px-3">Status</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($summary as $s)
                        <tr>
                            <td class="px-3 font-weight-bold text-dark">{{ $s['periode']->label }}</td>
                            <td class="text-center px-3">{{ $s['total'] }}</td>
                            <td class="text-center px-3">
                                <span class="badge badge-{{ $s['bayar'] == $s['total'] ? 'success' : 'warning' }} px-2 py-1">{{ $s['bayar'] }}</span>
                            </td>
                            <td class="text-right px-3 font-weight-bold text-success">Rp {{ number_format($s['nominal'],0,',','.') }}</td>
                            <td class="text-center px-3">
                                <span class="badge badge-{{ $s['periode']->status === 'aktif' ? 'success' : 'secondary' }} px-2 py-1">{{ ucfirst($s['periode']->status) }}</span>
                            </td>
                            <td class="text-center px-3">
                                <a href="{{ route('admin.iuran.show', $s['periode']) }}" class="btn btn-sm btn-primary px-3">
                                    <i class="fas fa-edit me-1"></i>Kelola Pembayaran
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada periode iuran. Silakan buat periode baru di menu Periode.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
