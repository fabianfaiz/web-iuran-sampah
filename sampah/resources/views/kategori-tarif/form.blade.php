@extends('layouts.app')

@section('title', isset($kategori) ? 'Edit Kategori Tarif' : 'Tambah Kategori Tarif')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 col-lg-6 mx-auto">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 px-3">
                <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-tags text-warning me-2"></i>{{ isset($kategori) ? 'Edit Kategori Tarif' : 'Tambah Kategori Tarif' }}</h5>
            </div>
            <div class="card-body p-3 p-md-4">
                <form method="POST" action="{{ isset($kategori) ? route('admin.kategori-tarif.update', $kategori) : route('admin.kategori-tarif.store') }}">
                    @csrf
                    @if(isset($kategori))
                        @method('PUT')
                    @endif
                    <div class="row">
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kategori" class="form-control" value="{{ isset($kategori) ? $kategori->nama_kategori : old('nama_kategori') }}" placeholder="Nama Kategori..." required>
                        </div>
                        <div class="col-12 col-sm-6 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Tarif <span class="text-danger">*</span></label>
                            <input type="text" name="tarif" class="form-control" value="{{ isset($kategori) ? $kategori->tarif : old('tarif') }}" placeholder="e.g. Rp 5.000 - Rp 20.000" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label font-weight-bold text-dark mb-1">Keterangan (Dasar Hukum / Perkades)</label>
                            <input type="text" name="keterangan" class="form-control" value="{{ isset($kategori) ? $kategori->keterangan : old('keterangan') }}" placeholder="e.g. Pasal 23 ayat 2a">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold"><i class="fas fa-save me-1"></i>Simpan</button>
                        <a href="{{ route('admin.kategori-tarif.index') }}" class="btn btn-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection