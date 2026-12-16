@extends('layouts.app')

@section('title', 'Data RT')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 px-3">
        <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-home me-2 text-info"></i>Data RT</h5>
        <a href="{{ route('admin.rt.create') }}" class="btn btn-primary btn-sm px-3"><i class="fas fa-plus me-1"></i>Tambah RT</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0" style="min-width: 480px;">
                <thead class="thead-light">
                    <tr>
                        <th class="text-center px-3" style="width: 130px;">RW</th>
                        <th class="px-3">Nama RT</th>
                        <th class="px-3">Ketua RT</th>
                        <th class="px-3">No. HP / WhatsApp</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($groupedRts as $rwId => $group)
                        @foreach ($group as $index => $rt)
                        <tr>
                            @if ($index === 0)
                                <td rowspan="{{ count($group) }}" class="text-center align-middle bg-light" style="vertical-align: middle !important;">
                                    <span class="badge badge-secondary px-3 py-2 font-weight-bold" style="font-size: 0.9rem;">
                                        {{ $rt->rw->nama_rw ?? 'RW -' }}
                                    </span>
                                </td>
                            @endif
                            <td class="px-3 font-weight-bold text-dark align-middle">{{ $rt->nama_rt }}</td>
                            <td class="px-3 font-weight-bold align-middle">{{ $rt->ketua_nama ?? '-' }}</td>
                            <td class="px-3 align-middle">
                                @if($rt->no_hp)
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $rt->no_hp);
                                        if (str_starts_with($cleanPhone, '0')) {
                                            $cleanPhone = '62' . substr($cleanPhone, 1);
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="badge badge-light border text-dark px-2 py-1" style="font-size: 0.85rem;" title="Hubungi via WhatsApp">
                                        <i class="fab fa-whatsapp text-success me-1"></i>{{ $rt->no_hp }}
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center px-3 align-middle">
                                <a href="{{ route('admin.rt.edit', $rt) }}" class="btn btn-xs btn-warning px-2" title="Edit"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.rt.destroy', $rt) }}" class="d-inline" onsubmit="return confirm('Hapus RT ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-xs btn-danger px-2" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data RT.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
