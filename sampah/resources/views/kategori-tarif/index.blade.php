@extends('layouts.app')

@section('title', 'Kategori & Tarif Iuran')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center py-3 px-3">
        <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-tags me-2 text-warning"></i>Kategori Tarif Iuran (Perkades Psl 22-23)</h5>
        <a href="{{ route('admin.kategori-tarif.create') }}" class="btn btn-primary btn-sm px-3"><i class="fas fa-plus me-1"></i>Tambah Kategori</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0" style="min-width: 480px;">
                <thead class="thead-light">
                    <tr>
                        <th class="px-3">Nama Kategori</th>
                        <th class="px-3">Tarif</th>
                        <th class="px-3">Keterangan</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kategori as $k)
                    <tr>
                        <td class="px-3 font-weight-bold text-dark">{{ $k->nama_kategori }}</td>
                        <td class="px-3 font-weight-bold text-success">{{ $k->tarif }}</td>
                        <td class="px-3"><small class="text-muted">{{ $k->keterangan }}</small></td>
                        <td class="text-center px-3">
                            <a href="{{ route('admin.kategori-tarif.edit', $k) }}" class="btn btn-xs btn-warning px-2" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.kategori-tarif.destroy', $k) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-xs btn-danger px-2" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
