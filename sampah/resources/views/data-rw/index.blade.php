@extends('layouts.app')

@section('title', 'Data RW')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 px-3">
        <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-map-marked-alt me-2 text-primary"></i>Data RW</h5>
        <a href="{{ route('admin.rw.create') }}" class="btn btn-primary btn-sm px-3"><i class="fas fa-plus me-1"></i>Tambah RW</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0" style="min-width: 480px;">
                <thead class="thead-light">
                    <tr>
                        <th class="px-3">Nama RW</th>
                        <th class="px-3">Ketua RW</th>
                        <th class="px-3">No. HP / WhatsApp</th>
                        <th class="text-center px-3">Jumlah RT</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rws as $rw)
                        <tr>
                            <td class="px-3 font-weight-bold text-dark">{{ $rw->nama_rw }}</td>
                            <td class="px-3 font-weight-bold">{{ $rw->ketua_nama ?? '-' }}</td>
                            <td class="px-3">
                                @if($rw->no_hp)
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $rw->no_hp);
                                        if (str_starts_with($cleanPhone, '0')) {
                                            $cleanPhone = '62' . substr($cleanPhone, 1);
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="badge badge-light border text-dark px-2 py-1" style="font-size: 0.85rem;" title="Hubungi via WhatsApp">
                                        <i class="fab fa-whatsapp text-success me-1"></i>{{ $rw->no_hp }}
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center px-3"><span class="badge badge-info px-2 py-1">{{ $rw->rts_count }} RT</span></td>
                            <td class="text-center px-3">
                                <a href="{{ route('admin.rw.edit', $rw) }}" class="btn btn-xs btn-warning px-2" title="Edit"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.rw.destroy', $rw) }}" class="d-inline" onsubmit="return confirm('Hapus RW ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-xs btn-danger px-2" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data RW.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">{{ $rws->links() }}</div>
</div>
@endsection
